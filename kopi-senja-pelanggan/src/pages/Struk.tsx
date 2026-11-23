import { useEffect, useState } from 'react';
import {
  IonButton,
  IonCard,
  IonCardContent,
  IonCardHeader,
  IonCardTitle,
  IonContent,
  IonHeader,
  IonItem,
  IonLabel,
  IonList,
  IonPage,
  IonSpinner,
  IonText,
  IonTitle,
  IonToolbar,
} from '@ionic/react';
import { useLocation, useNavigate } from 'react-router-dom';
import BottomNav from '../components/BottomNav';

const API_BASE_URL = 'http://127.0.0.1:8000/api';

const formatRupiah = (nilai: number | string) => {
  const angka = Number(nilai) || 0;
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(angka);
};

const Struk: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();
  const state =
    (location.state as { orderId?: string | number; orderData?: any } | null) || null;

  const orderId =
    state?.orderId ||
    new URLSearchParams(location.search).get('id') ||
    localStorage.getItem('last_order_id') ||
    '';

  const savedOrderRaw = localStorage.getItem('last_order_data');
  const savedOrder = savedOrderRaw ? JSON.parse(savedOrderRaw) : null;

  const [struk, setStruk] = useState<any>(state?.orderData || savedOrder || null);
  const [loading, setLoading] = useState<boolean>(!(state?.orderData || savedOrder));
  const [errorMsg, setErrorMsg] = useState<string>('');

  useEffect(() => {
    const token = localStorage.getItem('token');

    const loadFromIndex = async () => {
      if (!token) {
        if (!struk) {
          setErrorMsg('Data pesanan belum ditemukan.');
          setLoading(false);
        }
        return;
      }

      try {
        const res = await fetch(`${API_BASE_URL}/pelanggan/pesanan`, {
          headers: {
            Accept: 'application/json',
            Authorization: `Bearer ${token}`,
          },
        });

        const data = await res.json();
        if (!res.ok) {
          if (!struk) {
            setErrorMsg(data.message || 'Gagal memuat data pesanan.');
          }
          return;
        }

        const list: any[] = Array.isArray(data.data) ? data.data : [];
        const matched = orderId
          ? list.find((item) => String(item.id) === String(orderId))
          : list[0];

        if (matched) {
          setStruk(matched);
          setErrorMsg('');
        } else if (!struk) {
          setErrorMsg('Pesanan tidak ditemukan.');
        }
      } catch {
        if (!struk) {
          setErrorMsg('Tidak dapat terhubung ke server API.');
        }
      } finally {
        setLoading(false);
      }
    };

    loadFromIndex();
  }, [orderId]);

  const items =
    struk?.items ||
    struk?.details ||
    struk?.detail_pesanans ||
    struk?.detailPesanan ||
    struk?.menu ||
    [];

  const nomorMeja = struk?.nomor_meja || struk?.meja || struk?.no_meja || '-';
  const metodeBayar = struk?.metode_bayar || struk?.metode_pembayaran || '-';

  return (
    <IonPage>
      <IonHeader className="ks-header">
        <IonToolbar>
          <IonTitle>Struk Pesanan</IonTitle>
        </IonToolbar>
      </IonHeader>

      <IonContent fullscreen className="ion-padding ks-content">
        <div className="ks-wrap">
          {loading && (
            <div className="ion-text-center ion-padding">
              <IonSpinner />
            </div>
          )}

          {!loading && errorMsg && (
            <IonCard className="ks-card">
              <IonCardContent>
                <IonText color="danger">{errorMsg}</IonText>
                <IonButton
                  expand="block"
                  className="ion-margin-top ks-btn-primary"
                  onClick={() => navigate('/home', { replace: true })}
                >
                  Kembali ke Menu
                </IonButton>
              </IonCardContent>
            </IonCard>
          )}

          {!loading && !errorMsg && struk && (
            <IonCard className="ks-card">
              <IonCardHeader>
                <IonCardTitle>Kopi Senja</IonCardTitle>
                <div className="ks-struk-header-box">
                  <div className="ks-struk-grid">
                    <div>
                      <span>No. Pesanan</span>
                      <strong>#{struk.id || orderId || '-'}</strong>
                    </div>
                    <div>
                      <span>Meja</span>
                      <strong>Meja {nomorMeja}</strong>
                    </div>
                    <div>
                      <span>Pembayaran</span>
                      <strong>{metodeBayar}</strong>
                    </div>
                    <div>
                      <span>Status</span>
                      <strong>{struk.status || '-'}</strong>
                    </div>
                  </div>
                </div>
              </IonCardHeader>

              <IonCardContent>
                {Array.isArray(items) && items.length > 0 ? (
                  <IonList lines="none">
                    {items.map((item: any, idx: number) => {
                      const namaMenu =
                        item.nama_menu ||
                        item.menu?.nama_menu ||
                        item.menu?.name ||
                        item.name ||
                        `Menu ${idx + 1}`;
                      const qty = item.qty || item.jumlah || 1;
                      const subtotal =
                        item.subtotal ??
                        (item.harga || item.menu?.harga
                          ? (item.harga || item.menu?.harga) * qty
                          : null);

                      return (
                        <IonItem key={item.id ?? idx} lines="full" className="ks-row-item">
                          <IonLabel>
                            <h2>{namaMenu}</h2>
                            <p>Qty: {qty}</p>
                          </IonLabel>
                          {subtotal !== null ? (
                            <span slot="end" className="ks-price-pill">
                              {formatRupiah(subtotal)}
                            </span>
                          ) : null}
                        </IonItem>
                      );
                    })}
                  </IonList>
                ) : null}

                {struk.subtotal !== undefined ? (
                  <div className="ks-summary-line ion-margin-top">
                    <span>Subtotal</span>
                    <span>{formatRupiah(struk.subtotal)}</span>
                  </div>
                ) : null}
                {struk.service !== undefined ? (
                  <div className="ks-summary-line">
                    <span>Service</span>
                    <span>{formatRupiah(struk.service)}</span>
                  </div>
                ) : null}
                {struk.pajak !== undefined ? (
                  <div className="ks-summary-line">
                    <span>Pajak</span>
                    <span>{formatRupiah(struk.pajak)}</span>
                  </div>
                ) : null}
                {struk.total !== undefined || struk.total_harga !== undefined ? (
                  <div className="ks-summary-total">
                    <span>Total</span>
                    <span>{formatRupiah(struk.total ?? struk.total_harga)}</span>
                  </div>
                ) : null}

                <IonButton
                  expand="block"
                  className="ion-margin-top ks-btn-primary"
                  onClick={() => navigate('/home', { replace: true })}
                >
                  Kembali ke Menu
                </IonButton>
              </IonCardContent>
            </IonCard>
          )}
        </div>
      </IonContent>

      <BottomNav />
    </IonPage>
  );
};

export default Struk;