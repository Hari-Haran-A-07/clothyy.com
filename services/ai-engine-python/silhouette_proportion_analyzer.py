"""
Couture Silhouette Proportion and Drape Balance Analyzer.
Evaluates garment cut geometry, golden-ratio bodice balance, and tailoring adjustments.
"""
from typing import Dict, List, Any


class SilhouetteProportionAnalyzer:
    GOLDEN_RATIO = 1.618

    SILHOUETTE_TARGETS = {
        "Tailored Tuxedo": {"shoulder_waist_ratio": 1.38, "bodice_skirt_ratio": 0.62},
        "Bias-Cut Gown": {"shoulder_waist_ratio": 1.24, "bodice_skirt_ratio": 0.38},
        "A-Line Coat": {"shoulder_waist_ratio": 1.30, "bodice_skirt_ratio": 0.45},
        "Sculpted Corset": {"shoulder_waist_ratio": 1.52, "bodice_skirt_ratio": 0.50},
    }

    def analyze_proportions(
        self,
        silhouette: str,
        shoulder_cm: float,
        waist_cm: float,
        bodice_length_cm: float,
        total_length_cm: float,
    ) -> Dict[str, Any]:
        if min(shoulder_cm, waist_cm, bodice_length_cm, total_length_cm) <= 0:
            raise ValueError("All garment measurements must be strictly positive.")
        if bodice_length_cm >= total_length_cm:
            raise ValueError("Bodice length must be less than total garment length.")

        targets = self.SILHOUETTE_TARGETS.get(
            silhouette, self.SILHOUETTE_TARGETS["Tailored Tuxedo"]
        )

        shoulder_waist_ratio = shoulder_cm / waist_cm
        skirt_length_cm = total_length_cm - bodice_length_cm
        bodice_skirt_ratio = bodice_length_cm / skirt_length_cm

        sw_deviation = abs(shoulder_waist_ratio - targets["shoulder_waist_ratio"])
        bs_deviation = abs(bodice_skirt_ratio - targets["bodice_skirt_ratio"])

        # Weighted deviation penalty capped cleanly to [0, 100]
        raw_score = 100.0 - ((sw_deviation * 45.0) + (bs_deviation * 55.0))
        harmony_score = round(max(0.0, min(100.0, raw_score)), 2)

        adjustments: List[str] = []
        if shoulder_waist_ratio < targets["shoulder_waist_ratio"] - 0.08:
            adjustments.append("Taper waist darts by 1.5cm for sculpted definition")
        elif shoulder_waist_ratio > targets["shoulder_waist_ratio"] + 0.08:
            adjustments.append("Soften shoulder pad structure by 0.5cm")

        if bodice_skirt_ratio > targets["bodice_skirt_ratio"] + 0.06:
            adjustments.append("Raise waistline seam by 2.0cm to elongate lower drape")
        elif bodice_skirt_ratio < targets["bodice_skirt_ratio"] - 0.06:
            adjustments.append("Drop bodice waist seam by 1.5cm for balanced vertical flow")

        if not adjustments:
            adjustments.append("Proportions aligned with atelier master pattern")

        return {
            "silhouette": silhouette,
            "shoulder_waist_ratio": round(shoulder_waist_ratio, 3),
            "bodice_skirt_ratio": round(bodice_skirt_ratio, 3),
            "harmony_score": harmony_score,
            "golden_ratio_alignment": round(
                max(0.0, 1.0 - abs((skirt_length_cm / bodice_length_cm) - self.GOLDEN_RATIO) / self.GOLDEN_RATIO),
                3,
            ),
            "tailoring_notes": adjustments,
        }
