from Security.security import hash_password, verify_password


def test_hash_is_not_plaintext_and_verifies():
    hashed = hash_password("Clave123")
    assert hashed != "Clave123"
    assert verify_password("Clave123", hashed)
    assert not verify_password("Clave124", hashed)
