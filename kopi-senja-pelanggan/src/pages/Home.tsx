import { useEffect, useState } from 'react';
import {
  IonAlert,
  IonBadge,
  IonButton,
  IonButtons,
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
  IonSelect,
  IonSelectOption,
  IonSpinner,
  IonTitle,
  IonToolbar,
} from '@ionic/react';
import { useNavigate } from 'react-router-dom';
import BottomNav from '../components/BottomNav';
import './Home.css';

interface MenuItem {
  id: number;
  nama_menu: string;
  harga: number;
  status: string;
  is_habis?: boolean;
}

interface PesananItem {
  id: number;
  nomor_meja: number;
  metode_bayar: string;
  subtotal: string | number;
  service: string | number;
  pajak: string | number;
  total: string | number;
  status: string;
  created_at?: string;
}

const API_BASE_URL = 'http://127.0.0.1:8000/api';

const formatRupiah = (nilai: number | string) => {
  const angka = Number(nilai) || 0;
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(angka);
};

const Home: React.FC = () => {
  const navigate = useNavigate();
  const [menus, setMenus] = useState<MenuItem[]>([]);
  const [quantities, setQuantities] = useState<Record<number, number>>({});
  const [nomorMeja, setNomorMeja] = useState<number>(1);
  const [metodeBayar, setMetodeBayar] = useState<'Tunai' | 'QRIS'>('Tunai');
  const [pesanans, setPesanans] = useState<PesananItem[]>([]);
  const [lastOrderId, setLastOrderId] = useState<string>(
    () => localStorage.getItem('last_order_id') || ''
  );
  const [loading, setLoading] = useState<boolean>(false);
  const [submitting, setSubmitting] = useState<boolean>(false);
  const [loggingOut, setLoggingOut] = useState<boolean>(false);
  const [errorMsg, setErrorMsg] = useState<string>('');
  const [successMsg, setSuccessMsg] = useState<string>('');

  const getToken = () => localStorage.getItem('token') || '';

  const authHeaders = (): HeadersInit => ({
    'Content-Type': 'application/json',
    Accept: 'application/json',
    Authorization: `Bearer ${getToken()}`,
  });

  const fetchMenusAndOrders = async () => {
    setLoading(true);
    setErrorMsg('');
    try {
      const [menuRes, pesananRes] = await Promise.all([
        fetch(`${API_BASE_URL}/pelanggan/menus`, { headers: authHeaders() }),
        fetch(`${API_BASE_URL}/pelanggan/pesanan`, { headers: authHeaders() }),
      ]);

      const menuData = await menuRes.json();
      const pesananData = await pesananRes.json();

      if (!menuRes.ok) {
        setErrorMsg(menuData.message || 'Gagal memuat daftar menu.');
      } else {
        setMenus(menuData.data || []);
      }

      if (pesananRes.ok) {
        const listPesanan: PesananItem[] = pesananData.data || [];
        setPesanans(listPesanan);
        if (!localStorage.getItem('last_order_id') && listPesanan.length > 0) {
          const newestId = String(listPesanan[0].id);
          localStorage.setItem('last_order_id', newestId);
          setLastOrderId(newestId);
        }
      }
    } catch {
      setErrorMsg('Tidak dapat terhubung ke server API.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchMenusAndOrders();
  }, []);

  const updateQty = (menuId: number, delta: number) => {
    setQuantities((prev) => {
      const current = prev[menuId] || 0;
      const next = Math.max(0, current + delta);
      return { ...prev, [menuId]: next };
    });
  };

  const handleSubmitOrder = async () => {
    setErrorMsg('');
    setSuccessMsg('');

    const selectedMenu: Record<number, number> = {};
    Object.entries(quantities).forEach(([id, qty]) => {
      if (qty > 0) {
        selectedMenu[Number(id)] = qty;
      }
    });

    if (Object.keys(selectedMenu).length === 0) {
      setErrorMsg('Pilih minimal 1 menu terlebih dahulu.');
      return;
    }

    setSubmitting(true);
    try {
      const res = await fetch(`${API_BASE_URL}/pelanggan/pesanan`, {
        method: 'POST',
        headers: authHeaders(),
        body: JSON.stringify({
          nomor_meja: nomorMeja,
          metode_bayar: metodeBayar,
          menu: selectedMenu,
        }),
      });

      const data = await res.json();

      if (!res.ok) {
        const detailErrors = Array.isArray(data.errors) ? data.errors.join(' ') : '';
        setErrorMsg(detailErrors || data.message || 'Pesanan gagal dibuat.');
        return;
      }

      const createdOrder = data.data || data.pesanan || data;
      const orderId = createdOrder?.id;
      if (orderId) {
        localStorage.setItem('last_order_id', String(orderId));
        setLastOrderId(String(orderId));
      }
      if (createdOrder && typeof createdOrder === 'object') {
        localStorage.setItem('last_order_data', JSON.stringify(createdOrder));
      }

      setSuccessMsg(data.message || 'Pesanan berhasil dibuat.');
      setQuantities({});
      await fetchMenusAndOrders();
    } catch {
      setErrorMsg('Terjadi kesalahan jaringan saat mengirim pesanan.');
    } finally {
      setSubmitting(false);
    }
  };

  const handleLogout = async () => {
    setLoggingOut(true);
    try {
      const token = getToken();
      if (token) {
        await fetch(`${API_BASE_URL}/pelanggan/logout`, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            Authorization: `Bearer ${token}`,
          },
        });
      }
    } catch {
    } finally {
      localStorage.removeItem('token');
      localStorage.removeItem('last_order_id');
      localStorage.removeItem('last_order_data');
      setLoggingOut(false);
      navigate('/login', { replace: true });
    }
  };

  const estimasiSubtotal = menus.reduce((acc, item) => {
    const qty = quantities[item.id] || 0;
    return acc + Number(item.harga) * qty;
  }, 0);

  const estimasiService = estimasiSubtotal * 0.05;
  const estimasiPajak = (estimasiSubtotal + estimasiService) * 0.1;
  const estimasiTotal = estimasiSubtotal + estimasiService + estimasiPajak;

  return (
    <IonPage>
      <IonHeader className="ks-header">
        <IonToolbar>
          <IonTitle>Kopi Senja</IonTitle>
          <IonButtons slot="end">
            <IonButton onClick={fetchMenusAndOrders} disabled={loading || loggingOut}>
              Refresh
            </IonButton>
            <IonButton
              className="ks-logout-btn"
              onClick={handleLogout}
              disabled={loading || loggingOut}
            >
              {loggingOut ? '...' : 'Logout'}
            </IonButton>
          </IonButtons>
        </IonToolbar>
      </IonHeader>

      <IonContent fullscreen className="ion-padding ks-content">
        <div className="ks-wrap">
          <IonAlert
            isOpen={!!errorMsg}
            onDidDismiss={() => setErrorMsg('')}
            header="Informasi"
            message={errorMsg}
            buttons={['OK']}
          />

          <IonAlert
            isOpen={!!successMsg}
            onDidDismiss={() => setSuccessMsg('')}
            header="Berhasil"
            message={successMsg}
            buttons={['OK']}
          />

          <div className="ks-hero">
            <span className="ks-hero-tag">Self-Service</span>
            <h1>Kopi Senja</h1>
            <p>Pilih meja, atur pesanan, dan pantau status langsung dari ponsel.</p>
          </div>

          <div className="ks-section-title">Meja & Pembayaran</div>
          <IonCard className="ks-card">
            <IonCardContent>
              <IonItem lines="full" className="ks-row-item">
                <IonLabel>Nomor Meja</IonLabel>
                <IonSelect
                  value={nomorMeja}
                  interface="action-sheet"
                  onIonChange={(e) => setNomorMeja(Number(e.detail.value))}
                >
                  {[1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map((meja) => (
                    <IonSelectOption key={meja} value={meja}>
                      Meja {meja}
                    </IonSelectOption>
                  ))}
                </IonSelect>
              </IonItem>

              <IonItem lines="none" className="ks-row-item">
                <IonLabel>Metode Pembayaran</IonLabel>
                <IonSelect
                  value={metodeBayar}
                  interface="action-sheet"
                  onIonChange={(e) => setMetodeBayar(e.detail.value)}
                >
                  <IonSelectOption value="Tunai">Tunai</IonSelectOption>
                  <IonSelectOption value="QRIS">QRIS</IonSelectOption>
                </IonSelect>
              </IonItem>
            </IonCardContent>
          </IonCard>

          <div className="ks-section-title">Daftar Menu</div>
          <IonCard className="ks-card">
            <IonCardContent>
              {loading ? (
                <div className="ion-text-center ion-padding">
                  <IonSpinner />
                </div>
              ) : (
                <IonList lines="none">
                  {menus.map((menu) => {
                    const qty = quantities[menu.id] || 0;
                    const habis = Boolean(menu.is_habis);

                    return (
                      <IonItem key={menu.id} disabled={habis} lines="full" className="ks-row-item">
                        <IonLabel>
                          <h2>{menu.nama_menu}</h2>
                          <p className="ks-price-pill">{formatRupiah(menu.harga)}</p>
                          {habis && <IonBadge color="danger">Habis</IonBadge>}
                        </IonLabel>

                        <div slot="end" className="ks-qty-box">
                          <IonButton
                            size="small"
                            fill="outline"
                            disabled={habis || qty <= 0}
                            onClick={() => updateQty(menu.id, -1)}
                          >
                            -
                          </IonButton>
                          <span className="ks-qty-val">{qty}</span>
                          <IonButton
                            size="small"
                            fill="outline"
                            disabled={habis}
                            onClick={() => updateQty(menu.id, 1)}
                          >
                            +
                          </IonButton>
                        </div>
                      </IonItem>
                    );
                  })}
                </IonList>
              )}
            </IonCardContent>
          </IonCard>

          <div className="ks-section-title">Ringkasan Pesanan</div>
          <IonCard className="ks-card">
            <IonCardContent>
              <div className="ks-summary-line">
                <span>Subtotal</span>
                <span>{formatRupiah(estimasiSubtotal)}</span>
              </div>
              <div className="ks-summary-line">
                <span>Service (5%)</span>
                <span>{formatRupiah(estimasiService)}</span>
              </div>
              <div className="ks-summary-line">
                <span>Pajak (10%)</span>
                <span>{formatRupiah(estimasiPajak)}</span>
              </div>
              <div className="ks-summary-total">
                <span>Total</span>
                <span>{formatRupiah(estimasiTotal)}</span>
              </div>

              <IonButton
                expand="block"
                className="ion-margin-top ks-btn-primary"
                disabled={submitting}
                onClick={handleSubmitOrder}
              >
                {submitting ? 'Mengirim Pesanan...' : 'Buat Pesanan'}
              </IonButton>

         
            </IonCardContent>
          </IonCard>

          <div className="ks-section-title">Riwayat Pesanan</div>
          <IonCard className="ks-card">
            <IonCardHeader>
              <IonCardTitle>Pesanan Saya</IonCardTitle>
            </IonCardHeader>
            <IonCardContent>
              {pesanans.length === 0 ? (
                <p>Belum ada pesanan.</p>
              ) : (
                <IonList lines="none">
                  {pesanans.map((p) => (
                    <IonItem key={p.id} lines="full" className="ks-row-item">
                      <IonLabel>
                        <h2>
                          #{p.id} · Meja {p.nomor_meja}
                        </h2>
                        <p>
                          {p.metode_bayar} · {formatRupiah(p.total)}
                        </p>
                      </IonLabel>

                      <div slot="end" className="ks-order-actions">
                        <IonBadge color={p.status === 'Baru' ? 'warning' : 'medium'}>
                          {p.status}
                        </IonBadge>
                        <IonButton
                          size="small"
                          fill="outline"
                          className="ks-struk-mini-btn"
                          onClick={(e) => {
                            e.stopPropagation();
                            localStorage.setItem('last_order_id', String(p.id));
                            localStorage.setItem('last_order_data', JSON.stringify(p));
                            navigate('/struk', { state: { orderId: p.id, orderData: p } });
                          }}
                        >
                          Lihat Struk
                        </IonButton>
                      </div>
                    </IonItem>
                  ))}
                </IonList>
              )}
            </IonCardContent>
          </IonCard>
        </div>
      </IonContent>

      <BottomNav />
    </IonPage>
  );
};

export default Home;``