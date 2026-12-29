#!/usr/bin/env python3
"""Ujian unit untuk semakan keselarasan kandungan video <-> sari kata (scan_subtitles.py).

Fokus: mengesan sari kata yang milik video LAIN (kesilapan mirror / salinan salah) —
kesilapan lepas: w8G2piyhNlY memetakan ke mirror 7izUfgg4zX0 (khutbah lain).
"""

import os
import sys
import unittest

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import scan_subtitles as S  # noqa: E402


def _video(vid, lines, title="Tajuk Ujian"):
    subs = []
    t = 0.0
    for i, (en, bm) in enumerate(lines, 1):
        subs.append({
            "start_time": t,
            "end_time": t + 3.0,
            "target_text": en,
            "source_text": bm,
            "order": i,
        })
        t += 3.0
    return {
        "youtube_video_id": vid,
        "title": title,
        "kind": "special",
        "is_active": True,
        "subtitles": subs,
    }


def _codes(issues):
    return {x["code"] for x in issues}


class TestContentAlignment(unittest.TestCase):
    def test_no_content_issue_when_coverage_matches(self):
        v = _video("okVid000001", [("Hello world", "Helo dunia")] * 20)
        meta = {"title": "Hello World Talk", "duration_s": 60}
        issues, *_rest = S.analyze_video(v, None, None, meta=meta)
        self.assertFalse({c for c in _codes(issues) if c.startswith("content_")})

    def test_subtitles_longer_than_video_flags_high(self):
        # 40 baris x 3s = 120s sari kata, tetapi video hanya 60s -> milik video lain
        v = _video("longVid00001", [("Hello world", "Helo dunia")] * 40)
        meta = {"title": "Hello World Talk", "duration_s": 60}
        issues, *_rest = S.analyze_video(v, None, None, meta=meta)
        self.assertIn("content_duration_mismatch", _codes(issues))
        hi = [x for x in issues if x["code"] == "content_duration_mismatch"]
        self.assertEqual(hi[0]["sev"], "high")
        self.assertTrue(hi[0]["video_level"])
        self.assertEqual(hi[0]["line"], 0)

    def test_subtitles_cover_small_part_flags_short(self):
        v = _video("shortVid0001", [("Hello world", "Helo dunia")] * 20)  # tamat 60s
        meta = {"title": "Hello World Talk", "duration_s": 600}
        issues, *_rest = S.analyze_video(v, None, None, meta=meta)
        codes = _codes(issues)
        self.assertIn("content_duration_short", codes)
        item = [x for x in issues if x["code"] == "content_duration_short"][0]
        self.assertEqual(item["sev"], "high")  # < 60% liputan

    def test_mirror_duration_mismatch_flags_high(self):
        v = _video("mirVid000001", [("Hello world", "Helo dunia")] * 20)
        meta = {"title": "Hello World Talk", "duration_s": 60}
        mirror_meta = {"title": "Hello World Talk", "duration_s": 600}
        issues, *_rest = S.analyze_video(
            v, None, None, meta=meta, mirror_id="mirrorXXXXX1", mirror_meta=mirror_meta
        )
        item = [x for x in issues if x["code"] == "content_mirror_duration_mismatch"]
        self.assertTrue(item, "beza tempoh mirror sepatutnya ditanda")
        self.assertEqual(item[0]["sev"], "high")

    def test_mirror_without_metadata_flags_medium(self):
        v = _video("mirVid000002", [("Hello world", "Helo dunia")] * 20)
        meta = {"title": "Hello World Talk", "duration_s": 60}
        issues, *_rest = S.analyze_video(
            v, None, None, meta=meta, mirror_id="mirrorXXXXX2", mirror_meta=None
        )
        item = [x for x in issues if x["code"] == "content_mirror_unverified"]
        self.assertTrue(item)
        self.assertEqual(item[0]["sev"], "medium")

    def test_duplicate_content_across_videos_is_detected(self):
        lines = [(f"Sentence number {i} about patience", f"Ayat nombor {i} tentang kesabaran") for i in range(1, 41)]
        a = _video("dupVid000001", lines)
        b = _video("dupVid000002", lines)
        dup = S.detect_duplicate_content([a, b])
        self.assertIn("dupVid000001", dup)
        self.assertIn("dupVid000002", dup)
        other, frac = dup["dupVid000001"][0]
        self.assertEqual(other, "dupVid000002")
        self.assertGreater(frac, 0.9)

    def test_generic_short_replies_not_flagged_duplicate(self):
        a = _video("genVid000001", [("Okay.", "Baiklah.")] * 40)
        b = _video("genVid000002", [("Okay.", "Baiklah.")] * 40)
        dup = S.detect_duplicate_content([a, b])
        self.assertEqual(dup, {})  # baris pendek (<25 aksara) diabaikan

    def test_title_keywords_absent_is_signal_not_issue(self):
        v = _video("ttlVid000001", [("Some unrelated words here", "Beberapa perkataan lain")] * 5)
        meta = {"title": "Astronomy Lecture", "duration_s": 15}
        issues, _mr, _runs, stats = S.analyze_video(v, None, None, meta=meta)
        self.assertNotIn("content_title_keywords_absent", _codes(issues))
        signals = [s[0] for s in stats["content"].get("signals", [])]
        self.assertIn("content_title_keywords_absent", signals)

    def test_missing_metadata_is_signal_not_issue(self):
        v = _video("nonVid000001", [("Hello world", "Helo dunia")] * 3)
        issues, _mr, _runs, stats = S.analyze_video(v, None, None, meta=None)
        self.assertNotIn("content_meta_missing", _codes(issues))
        self.assertIn("content_meta_missing", [s[0] for s in stats["content"].get("signals", [])])

    def test_title_overlap(self):
        self.assertIsNone(S.title_overlap("", "Some Title"))
        high = S.title_overlap("New | Why Make Peace? Resolving your Disputes - Mufti Menk",
                               "Why Make Peace? Resolving your Disputes | Mufti Menk")
        low = S.title_overlap("Why Make Peace? Resolving your Disputes - Mufti Menk",
                              "How to Cook Rice at Home Every Day")
        self.assertGreater(high, 0.5)
        self.assertEqual(low, 0.0)

    def test_ai_review_does_not_clear_content_issue(self):
        v = _video("conVid000001", [("Hello world", "Helo dunia")] * 40)
        meta = {"title": "Hello World Talk", "duration_s": 60}
        issues, *_rest = S.analyze_video(
            v, {i: "ok" for i in range(1, 41)}, None, meta=meta
        )
        self.assertIn("content_duration_mismatch", _codes(issues))


if __name__ == "__main__":
    unittest.main()
