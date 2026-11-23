import { useState } from 'react';
import {
  IonAlert,
  IonButton,
  IonCard,
  IonCardContent,
  IonContent,
  IonHeader,
  IonInput,
  IonLabel,
  IonPage,
  IonTitle,
  IonToolbar,
} from '@ionic/react';
import { useNavigate } from 'react-router-dom';

const API_BASE_URL = 'http://127.0.0.1:8000/api';

const Login: React.FC = () => {
  const navigate = useNavigate();
  const [phone, setPhone] = useState<string>('');
  const [password, setPassword] = useState<string>('');
  const [loading, setLoading] = useState<boolean>(false);
  const [errorMsg, setErrorMsg] = useState<string>('');

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    setLoading(true);

    try {
      const res = await fetch(`${API_BASE_URL}/pelanggan/login`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          phone,
          password,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        setErrorMsg(data.message || 'Login gagal. Periksa nomor HP dan password.');
        return;
      }

      const token = data.token || data.access_token || data.data?.token || '';
      if (token) {
        localStorage.setItem('token', token);
      }

      navigate('/home', { replace: true });
    } catch {
      setErrorMsg('Tidak dapat terhubung ke server API.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonHeader className="ks-header">
        <IonToolbar>
          <IonTitle>Kopi Senja</IonTitle>
        </IonToolbar>
      </IonHeader>

      <IonContent fullscreen className="ion-padding ks-content">
        <div className="ks-auth-wrap">
          <IonAlert
            isOpen={!!errorMsg}
            onDidDismiss={() => setErrorMsg('')}
            header="Gagal Login"
            message={errorMsg}
            buttons={['OK']}
          />

          <div className="ks-hero">
            <span className="ks-hero-tag">Masuk Akun</span>
            <h1>Kopi Senja</h1>
            <p>Masuk untuk memesan menu dan melihat struk pesananmu.</p>
          </div>

          <IonCard className="ks-card">
            <IonCardContent>
              <form onSubmit={handleLogin}>
                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 0 }}>
                  Nomor HP
                </IonLabel>
                <IonInput
                  className="ks-auth-input"
                  type="tel"
                  placeholder="08xxxxxxxxxx"
                  value={phone}
                  onIonInput={(e) => setPhone(String(e.detail.value ?? ''))}
                  required
                />

                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 4 }}>
                  Password
                </IonLabel>
                <IonInput
                  className="ks-auth-input"
                  type="password"
                  placeholder="Masukkan password"
                  value={password}
                  onIonInput={(e) => setPassword(String(e.detail.value ?? ''))}
                  required
                />

                <IonButton
                  expand="block"
                  type="submit"
                  className="ion-margin-top ks-btn-primary"
                  disabled={loading}
                >
                  {loading ? 'Masuk...' : 'Login'}
                </IonButton>

                <IonButton
                expand="block"
                fill="clear"
                className="ion-margin-top"
                onClick={() => navigate('/lupa-password')}
                >
                Lupa password?
                </IonButton>

                <IonButton
                  expand="block"
                  fill="outline"
                  className="ion-margin-top ks-btn-outline"
                  onClick={() => navigate('/register')}
                >
                  Belum punya akun? Daftar di sini
                </IonButton>
              </form>
            </IonCardContent>
          </IonCard>
        </div>
      </IonContent>
    </IonPage>
  );
};

export default Login;