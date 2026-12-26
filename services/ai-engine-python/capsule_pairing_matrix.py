"""
Haute Couture Capsule Wardrobe Pairing Compatibility Matrix.
Scores 3-piece outfit ensembles (outerwear, centerpiece garment, accessory) across formality,
textile texture pairing, and silhouette balance.
"""
from typing import Dict, Any, List


class CapsulePairingMatrix:
    COMPATIBLE_TEXTILES = {
        ("cashmere", "mulberry_silk"): 0.95,
        ("wool_crepe", "silk_organza"): 0.90,
        ("silk_velvet", "metallic_brocade"): 0.88,
        ("lambskin", "cashmere"): 0.92,
    }

    def _texture_affinity(self, textile_a: str, textile_b: str) -> float:
        if textile_a == textile_b:
            return 0.85
        pair = (textile_a, textile_b)
        rev_pair = (textile_b, textile_a)
        return self.COMPATIBLE_TEXTILES.get(pair, self.COMPATIBLE_TEXTILES.get(rev_pair, 0.65))

    def score_ensemble(
        self,
        outerwear: Dict[str, Any],
        centerpiece: Dict[str, Any],
        accessory: Dict[str, Any],
    ) -> Dict[str, Any]:
        formalities = [
            float(outerwear.get("formality", 0.5)),
            float(centerpiece.get("formality", 0.5)),
            float(accessory.get("formality", 0.5)),
        ]
        formality_spread = max(formalities) - min(formalities)
        formality_score = max(0.0, 100.0 - (formality_spread * 120.0))

        t1 = self._texture_affinity(
            str(outerwear.get("textile", "")),
            str(centerpiece.get("textile", "")),
        )
        t2 = self._texture_affinity(
            str(centerpiece.get("textile", "")),
            str(accessory.get("textile", "")),
        )
        texture_score = ((t1 + t2) / 2.0) * 100.0

        silhouettes = [
            str(outerwear.get("volume", "tailored")),
            str(centerpiece.get("volume", "fitted")),
        ]
        # Contrast pairing ("oversized" + "fitted" or "tailored" + "draped") scores higher than double-oversized
        if silhouettes[0] == "oversized" and silhouettes[1] == "oversized":
            proportion_score = 55.0
        elif silhouettes[0] != silhouettes[1]:
            proportion_score = 96.0
        else:
            proportion_score = 84.0

        total_score = round(
            (formality_score * 0.40) + (texture_score * 0.35) + (proportion_score * 0.25),
            2,
        )

        notes: List[str] = []
        if formality_spread > 0.35:
            notes.append("Formality mismatch across capsule pieces.")
        if proportion_score < 65.0:
            notes.append("Dual oversized volumes may obscure garment drape.")

        return {
            "synergy_score": total_score,
            "recommended": total_score >= 78.0,
            "formality_spread": round(formality_spread, 2),
            "curator_notes": notes,
        }
