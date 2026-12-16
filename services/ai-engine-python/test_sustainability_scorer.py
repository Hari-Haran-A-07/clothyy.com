import unittest
from sustainability_scorer import TextileSustainabilityScorer


class TestTextileSustainabilityScorer(unittest.TestCase):
    def setUp(self):
        self.scorer = TextileSustainabilityScorer()

    def test_recycled_cashmere_with_certifications_reaches_gold(self):
        result = self.scorer.score_material_lot(
            material_key="recycled_cashmere",
            weight_kg=1.4,
            certifications=["GOTS", "RWS", "ATELIER_TRACEABLE"],
            local_mill_distance_km=120.0,
        )
        self.assertGreaterEqual(result["sustainability_score"], 85.0)
        self.assertEqual(result["rating_tier"], "Atelier Gold Certified")
        self.assertGreater(result["estimated_carbon_kg"], 0.0)

    def test_long_haul_virgin_material_scores_lower(self):
        result = self.scorer.score_material_lot(
            material_key="virgin_cashmere",
            weight_kg=2.0,
            certifications=[],
            local_mill_distance_km=6000.0,
        )
        self.assertLess(result["sustainability_score"], 65.0)
        self.assertEqual(result["rating_tier"], "Standard Luxury")

    def test_invalid_inputs_raise_value_error(self):
        with self.assertRaises(ValueError):
            self.scorer.score_material_lot("peace_silk", -0.5, [], 100.0)

        with self.assertRaises(ValueError):
            self.scorer.score_material_lot("peace_silk", 1.0, [], -10.0)


if __name__ == "__main__":
    unittest.main()
