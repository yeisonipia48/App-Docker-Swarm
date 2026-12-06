from fastapi.testclient import TestClient

import main


def test_protected_routes_require_api_key(monkeypatch):
    monkeypatch.setattr(main, "API_KEY", "test-key")
    client = TestClient(main.app)

    assert client.get("/users").status_code == 401
    assert client.get("/users", headers={"X-API-Key": "wrong"}).status_code == 401
    assert client.post("/auth/login", json={"usuario": "a", "password": "b"}).status_code == 401


def test_health_is_public_even_without_api_key(monkeypatch):
    monkeypatch.setattr(main, "API_KEY", "test-key")
    client = TestClient(main.app, raise_server_exceptions=False)

    response = client.get("/health")
    assert response.status_code in {200, 503}


def test_security_headers_are_present_on_unauthorized_response(monkeypatch):
    monkeypatch.setattr(main, "API_KEY", "test-key")
    client = TestClient(main.app)

    response = client.get("/users")

    assert response.status_code == 401
    assert response.headers["X-Content-Type-Options"] == "nosniff"
    assert response.headers["Referrer-Policy"] == "no-referrer"
    assert response.headers["Cache-Control"] == "no-store"
