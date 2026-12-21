export function getOrCreateVisitorId(): string | null {
  try {
    let vid = localStorage.getItem("be_vid");
    if (!vid || !/^[a-zA-Z0-9_\-]{1,64}$/.test(vid)) {
      vid = "v_" + Math.random().toString(36).substring(2, 10) + Date.now().toString(36);
      localStorage.setItem("be_vid", vid);
    }
    return vid;
  } catch {
    return null;
  }
}
