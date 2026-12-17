import unittest
from occasion_dress_scorer import OccasionDressScorer


class TestOccasionDressScorer(unittest.TestCase):
    def setUp(self):
        self.scorer = OccasionDressScorer()

    def test_scores_black_tie_gown_highly_for_temperate_gala(self):
        result = self.scorer.evaluate_garment_fit(
            dress_code="BLACK_TIE",
            garment_formality_index=0.88,
            fabric_gsm=210.0,
            venue_temp_c=19.0,
        )
        self.assertTrue(result["dress_code_compliant"])
        self.assertGreaterEqual(result["compatibility_score"], 90.0)
        self.assertEqual(result["layering_notes"], [])

    def test_recommends_cape_layering_for_light_chiffon_in_cold_venue(self):
        result = self.scorer.evaluate_garment_fit(
            dress_code="WHITE_TIE_GALA",
            garment_formality_index=0.95,
            fabric_gsm=75.0,
            venue_temp_c=8.0,
        )
        self.assertTrue(result["dress_code_compliant"])
        self.assertTrue(any("cashmere opera cape" in note for note in result["layering_notes"]))

    def test_flags_non_compliant_casual_piece_for_white_tie(self):
        result = self.scorer.evaluate_garment_fit(
            dress_code="WHITE_TIE_GALA",
            garment_formality_index=0.30,
            fabric_gsm=200.0,
            venue_temp_c=20.0,
        )
        self.assertFalse(result["dress_code_compliant"])


if __name__ == "__main__":
    unittest.main()
