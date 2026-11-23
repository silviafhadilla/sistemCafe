import { IonFooter, IonToolbar } from '@ionic/react';
import { useLocation, useNavigate } from 'react-router-dom';

const BottomNav: React.FC = () => {
  const navigate = useNavigate();
  const location = useLocation();

  const isMenu = location.pathname.startsWith('/home');
  const isStruk = location.pathname.startsWith('/struk');

  return (
    <IonFooter className="ks-footer">
      <IonToolbar>
        <div className="ks-bottom-nav">
        
          
        </div>
      </IonToolbar>
    </IonFooter>
  );
};

export default BottomNav;