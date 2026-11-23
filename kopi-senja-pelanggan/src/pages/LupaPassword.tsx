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

const LupaPassword: React.FC = () => {
  const navigate = useNavigate();
  const [phone, setPhone] = useState<string>('');
  const [catatan, setCatatan] = useState<string>('');
  const [loading, setLoading] = useState<boolean>(false);
  const [errorMsg, setErrorMsg] = useState<string>('');
  const [successMsg, setSuccessMsg] = useState<string>('');

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    setSuccessMsg('');
    setLoading(true);

    try {
      const res = await fetch(`${API_BASE_URL}/pelanggan/lupa-password`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          phone,
          catatan,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        setErrorMsg(data.message || 'Gagal mengirim permintaan lupa password.');
        return;
      }

      setSuccessMsg(
        data.message || 'Permintaan terkirim. Silakan temui kasir untuk reset password.'
      );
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
            header="Informasi"
            message={errorMsg}
            buttons={['OK']}
          />

          <IonAlert
            isOpen={!!successMsg}
            onDidDismiss={() => {
              setSuccessMsg('');
              navigate('/login', { replace: true });
            }}
            header="Terkirim"
            message={successMsg}
            buttons={['OK']}
          />

          <div className="ks-hero">
            <span className="ks-hero-tag">Lupa Password</span>
            <h1>Reset Akun Pelanggan</h1>
            <p>Masukkan nomor HP yang terdaftar agar kasir bisa mereset password akunmu.</p>
          </div>

          <IonCard className="ks-card">
            <IonCardContent>
              <form onSubmit={handleSubmit}>
                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 0 }}>
                  Nomor HP Terdaftar
                </IonLabel>
                <IonInput
                  className="ks-auth-input"
                  type="tel"
                  placeholder="08xxxxxxxxxx"
                  value={phone}
                  onIonInput={(e) => setPhone(String(e.detail.value ?? ''))}
                  required
                />

                <IonButton
                  expand="block"
                  type="submit"
                  className="ion-margin-top ks-btn-primary"
                  disabled={loading}
                >
                  {loading ? 'Mengirim...' : 'Ajukan ke Kasir'}
                </IonButton>

                <IonButton
                  expand="block"
                  fill="outline"
                  className="ion-margin-top ks-btn-outline"
                  onClick={() => navigate('/login')}
                >
                  Kembali ke Login
                </IonButton>
              </form>
            </IonCardContent>
          </IonCard>
        </div>
      </IonContent>
    </IonPage>
  );
};

export default LupaPassword;