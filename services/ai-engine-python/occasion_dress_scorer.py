"""
Couture Occasion Dress-Code Compatibility and Climate Layering Scorer.
Evaluates garment alignment with formal events (white-tie gala, black-tie, cocktail, private salon)
and calculates thermal comfort suitability for venue ambient temperatures.
"""
from typing import Dict, Any, List


class OccasionDressScorer:
    DRESS_CODE_TARGET_FORMALITY = {
        "WHITE_TIE_GALA": (0.90, 1.00),
        "BLACK_TIE": (0.75, 0.95),
        "COCKTAIL_ATELIER": (0.50, 0.80),
        "RESORT_GALLERY": (0.30, 0.65),
    }

    def evaluate_garment_fit(
        self,
        dress_code: str,
        garment_formality_index: float,
        fabric_gsm: float,
        venue_temp_c: float,
    ) -> Dict[str, Any]:
        if dress_code not in self.DRESS_CODE_TARGET_FORMALITY:
            raise ValueError(f"Unsupported dress code: {dress_code}")
        if not 0.0 <= garment_formality_index <= 1.0:
            raise ValueError("garment_formality_index must be between 0.0 and 1.0")

        min_f, max_f = self.DRESS_CODE_TARGET_FORMALITY[dress_code]
        if min_f <= garment_formality_index <= max_f:
            formality_score = 100.0
        else:
            distance = min(abs(garment_formality_index - min_f), abs(garment_formality_index - max_f))
            formality_score = max(0.0, 100.0 - (distance * 150.0))

        # Estimate comfortable GSM bounds by venue temperature
        ideal_gsm = max(80.0, min(600.0, 420.0 - (venue_temp_c * 11.0)))
        gsm_delta = abs(fabric_gsm - ideal_gsm)
        climate_score = max(0.0, 100.0 - (gsm_delta / 4.0))

        overall = round((formality_score * 0.65) + (climate_score * 0.35), 2)

        layering_notes: List[str] = []
        if fabric_gsm < ideal_gsm - 110.0:
            layering_notes.append("Recommend pairing with cashmere opera cape or silk-lined stole.")
        elif fabric_gsm > ideal_gsm + 120.0:
            layering_notes.append("Heavy weave for venue climate; consider lighter organza lining.")

        return {
            "dress_code": dress_code,
            "compatibility_score": overall,
            "dress_code_compliant": formality_score >= 70.0,
            "ideal_gsm_estimate": round(ideal_gsm, 1),
            "layering_notes": layering_notes,
        }
