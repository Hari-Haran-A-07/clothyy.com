import unittest
from capsule_pairing_matrix import CapsulePairingMatrix


class TestCapsulePairingMatrix(unittest.TestCase):
    def setUp(self):
        self.matrix = CapsulePairingMatrix()

    def test_high_synergy_cashmere_and_mulberry_silk_ensemble(self):
        result = self.matrix.score_ensemble(
            outerwear={"textile": "cashmere", "formality": 0.85, "volume": "tailored"},
            centerpiece={"textile": "mulberry_silk", "formality": 0.90, "volume": "draped"},
            accessory={"textile": "lambskin", "formality": 0.82, "volume": "structured"},
        )
        self.assertTrue(result["recommended"])
        self.assertGreaterEqual(result["synergy_score"], 85.0)
        self.assertEqual(result["curator_notes"], [])

    def test_flags_formality_mismatch_and_double_oversized_volume(self):
        result = self.matrix.score_ensemble(
            outerwear={"textile": "denim", "formality": 0.20, "volume": "oversized"},
            centerpiece={"textile": "metallic_brocade", "formality": 0.95, "volume": "oversized"},
            accessory={"textile": "nylon", "formality": 0.25, "volume": "compact"},
        )
        self.assertFalse(result["recommended"])
        self.assertEqual(len(result["curator_notes"]), 2)


if __name__ == "__main__":
    unittest.main()
