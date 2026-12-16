import unittest
from silhouette_proportion_analyzer import SilhouetteProportionAnalyzer


class TestSilhouetteProportionAnalyzer(unittest.TestCase):
    def setUp(self):
        self.analyzer = SilhouetteProportionAnalyzer()

    def test_ideal_bias_cut_gown_scores_high(self):
        # shoulder/waist = 40/32 = 1.25 (target 1.24), bodice/skirt = 38/100 = 0.38 (target 0.38)
        result = self.analyzer.analyze_proportions(
            silhouette="Bias-Cut Gown",
            shoulder_cm=40.0,
            waist_cm=32.0,
            bodice_length_cm=38.0,
            total_length_cm=138.0,
        )
        self.assertGreaterEqual(result["harmony_score"], 95.0)
        self.assertEqual(
            result["tailoring_notes"],
            ["Proportions aligned with atelier master pattern"],
        )

    def test_recommends_adjustments_for_imbalanced_ratio(self):
        result = self.analyzer.analyze_proportions(
            silhouette="Sculpted Corset",
            shoulder_cm=38.0,
            waist_cm=34.0,  # ratio ~1.12 vs target 1.52
            bodice_length_cm=55.0,
            total_length_cm=110.0,  # ratio 1.0 vs target 0.50
        )
        self.assertLess(result["harmony_score"], 75.0)
        self.assertEqual(len(result["tailoring_notes"]), 2)

    def test_rejects_invalid_measurements(self):
        with self.assertRaises(ValueError):
            self.analyzer.analyze_proportions("A-Line Coat", 0.0, 70.0, 40.0, 120.0)

        with self.assertRaises(ValueError):
            self.analyzer.analyze_proportions("A-Line Coat", 42.0, 70.0, 120.0, 100.0)


if __name__ == "__main__":
    unittest.main()
