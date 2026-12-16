"""
Sustainable Textile Provenance and Carbon Footprint Scorer.
Evaluates luxury material lots for water stewardship, circularity, and ethical craft certifications.
"""
from typing import Dict, List, Any


class TextileSustainabilityScorer:
    BASE_MATERIAL_PROFILES = {
        "organic_mulberry_silk": {"carbon_kg_per_kg": 4.8, "water_l_per_kg": 1100, "circularity": 0.88},
        "recycled_cashmere": {"carbon_kg_per_kg": 3.2, "water_l_per_kg": 650, "circularity": 0.94},
        "virgin_cashmere": {"carbon_kg_per_kg": 18.5, "water_l_per_kg": 4200, "circularity": 0.52},
        "vegetable_tanned_leather": {"carbon_kg_per_kg": 11.0, "water_l_per_kg": 2400, "circularity": 0.72},
        "peace_silk": {"carbon_kg_per_kg": 4.1, "water_l_per_kg": 950, "circularity": 0.91},
    }

    CERTIFICATION_BONUSES = {
        "GOTS": 8.0,
        "OEKO_TEX_100": 6.0,
        "RWS": 7.5,
        "LWG_GOLD": 7.0,
        "ATELIER_TRACEABLE": 5.5,
    }

    def score_material_lot(
        self,
        material_key: str,
        weight_kg: float,
        certifications: List[str],
        local_mill_distance_km: float,
    ) -> Dict[str, Any]:
        if weight_kg <= 0:
            raise ValueError("Material weight must be strictly positive.")
        if local_mill_distance_km < 0:
            raise ValueError("Mill transport distance cannot be negative.")

        profile = self.BASE_MATERIAL_PROFILES.get(
            material_key,
            {"carbon_kg_per_kg": 12.0, "water_l_per_kg": 2500, "circularity": 0.60},
        )

        # Transport emission estimate (~0.00012 kg CO2e per kg-km)
        transport_carbon = weight_kg * local_mill_distance_km * 0.00012
        total_carbon_kg = round((weight_kg * profile["carbon_kg_per_kg"]) + transport_carbon, 3)
        total_water_liters = round(weight_kg * profile["water_l_per_kg"], 1)

        base_score = profile["circularity"] * 75.0
        cert_bonus = sum(self.CERTIFICATION_BONUSES.get(c, 0.0) for c in set(certifications))
        distance_penalty = min(15.0, local_mill_distance_km / 500.0)

        final_score = round(max(0.0, min(100.0, base_score + cert_bonus - distance_penalty)), 2)

        tier = (
            "Atelier Gold Certified"
            if final_score >= 85.0
            else ("Conscious Couture" if final_score >= 65.0 else "Standard Luxury")
        )

        return {
            "material": material_key,
            "sustainability_score": final_score,
            "rating_tier": tier,
            "estimated_carbon_kg": total_carbon_kg,
            "estimated_water_liters": total_water_liters,
            "verified_certifications": sorted(set(certifications)),
        }
