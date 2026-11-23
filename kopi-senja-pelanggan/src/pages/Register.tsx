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

const Register: React.FC = () => {
  const navigate = useNavigate();
  const [name, setName] = useState<string>('');
  const [phone, setPhone] = useState<string>('');
  const [password, setPassword] = useState<string>('');
  const [passwordConfirmation, setPasswordConfirmation] = useState<string>('');
  const [loading, setLoading] = useState<boolean>(false);
  const [errorMsg, setErrorMsg] = useState<string>('');
  const [successMsg, setSuccessMsg] = useState<string>('');

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');
    setSuccessMsg('');
    setLoading(true);

    try {
      const res = await fetch(`${API_BASE_URL}/pelanggan/register`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          name,
          phone,
          password,
          password_confirmation: passwordConfirmation,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        const detailErrors = Array.isArray(data.errors)
          ? data.errors.join(' ')
          : data.errors && typeof data.errors === 'object'
            ? Object.values(data.errors).flat().join(' ')
            : '';
        setErrorMsg(detailErrors || data.message || 'Registrasi gagal.');
        return;
      }

      setSuccessMsg(data.message || 'Akun berhasil dibuat. Silakan login.');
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
            header="Gagal Daftar"
            message={errorMsg}
            buttons={['OK']}
          />

          <IonAlert
            isOpen={!!successMsg}
            onDidDismiss={() => {
              setSuccessMsg('');
              navigate('/login', { replace: true });
            }}
            header="Berhasil"
            message={successMsg}
            buttons={['OK']}
          />

          <div className="ks-hero">
            <span className="ks-hero-tag">Daftar Pelanggan</span>
            <h1>Buat Akun Baru</h1>
            <p>Lengkapi data di bawah untuk mulai memesan di Kopi Senja.</p>
          </div>

          <IonCard className="ks-card">
            <IonCardContent>
              <form onSubmit={handleRegister}>
                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 0 }}>
                  Nama Lengkap
                </IonLabel>
                <IonInput
                  className="ks-auth-input"
                  type="text"
                  placeholder="Nama lengkap kamu"
                  value={name}
                  onIonInput={(e) => setName(String(e.detail.value ?? ''))}
                  required
                />

                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 4 }}>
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
                  placeholder="Buat password"
                  value={password}
                  onIonInput={(e) => setPassword(String(e.detail.value ?? ''))}
                  required
                />

                <IonLabel className="ks-section-title" style={{ display: 'block', marginTop: 4 }}>
                  Konfirmasi Password
                </IonLabel>
                <IonInput
                  className="ks-auth-input"
                  type="password"
                  placeholder="Ulangi password"
                  value={passwordConfirmation}
                  onIonInput={(e) => setPasswordConfirmation(String(e.detail.value ?? ''))}
                  required
                />

                <IonButton
                  expand="block"
                  type="submit"
                  className="ion-margin-top ks-btn-primary"
                  disabled={loading}
                >
                  {loading ? 'Mendaftarkan...' : 'Daftar Akun'}
                </IonButton>

                <IonButton
                  expand="block"
                  fill="outline"
                  className="ion-margin-top ks-btn-outline"
                  onClick={() => navigate('/login')}
                >
                  Sudah punya akun? Login di sini
                </IonButton>
              </form>
            </IonCardContent>
          </IonCard>
        </div>
      </IonContent>
    </IonPage>
  );
};

export default Register;