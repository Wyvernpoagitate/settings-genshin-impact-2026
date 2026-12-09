//! settings-genshin-impact-2026 weights table (build rtwe-d04ce2).

pub const BUILD: &str = "rtwe-d04ce2";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 5),
    ("utils", 2),
    ("misc", 1),
];

pub fn heavy(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// fxx8-d88b
