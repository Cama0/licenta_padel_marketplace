import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';

// Layout
import Layout from './components/Layout';

// Pagini publice
import Home from './pages/Home';
import Products from './pages/Products';
import ProductDetail from './pages/ProductDetail';
import Buyback from './pages/Buyback';
import Login from './pages/Login';
import Register from './pages/Register';
import MyRequests from './pages/MyRequests';
import RacketAdvisor from './pages/RacketAdvisor';
import AboutUs from './pages/AboutUs';
import HowBuyback from './pages/HowBuyback';
import ReturnPolicy from './pages/ReturnPolicy';
import TermsConditions from './pages/TermsConditions';

// Pagini admin
import AdminLayout from './pages/admin/AdminLayout';
import Dashboard from './pages/admin/Dashboard';
import AdminProducts from './pages/admin/AdminProducts';
import AdminBrands from './pages/admin/AdminBrands';
import AdminCategories from './pages/admin/AdminCategories';
import AdminPadelRackets from './pages/admin/AdminPadelRackets';
import AdminEvaluation from './pages/admin/AdminEvaluation';
import AdminBuybackRequests from './pages/admin/AdminBuybackRequests';

// Rută protejată (necesită autentificare)
function PrivateRoute({ children }) {
    const { user, loading } = useAuth();
    if (loading) return <div className="text-center py-20">Se încarcă...</div>;
    return user ? children : <Navigate to="/login" />;
}

// Rută admin (necesită rol admin)
function AdminRoute({ children }) {
    const { user, loading } = useAuth();
    if (loading) return <div className="text-center py-20">Se încarcă...</div>;
    if (!user) return <Navigate to="/login" />;
    if (user.role !== 'admin') return <Navigate to="/" />;
    return children;
}

function App() {
    return (
        <BrowserRouter>
            <AuthProvider>
                <Routes>
                    <Route element={<Layout />}>
                        {/* Rute publice */}
                        <Route path="/" element={<Home />} />
                        <Route path="/products" element={<Products />} />
                        <Route path="/products/:slug" element={<ProductDetail />} />
                        <Route path="/buyback" element={<Buyback />} />
                        <Route path="/advisor" element={<RacketAdvisor />} />
                        <Route path="/despre-noi" element={<AboutUs />} />
                        <Route path="/cum-functioneaza-buyback" element={<HowBuyback />} />
                        <Route path="/politica-retur" element={<ReturnPolicy />} />
                        <Route path="/termeni-conditii" element={<TermsConditions />} />
                        <Route path="/login" element={<Login />} />
                        <Route path="/register" element={<Register />} />

                        {/* Rute autentificate */}
                        <Route path="/my-requests" element={
                            <PrivateRoute><MyRequests /></PrivateRoute>
                        } />

                        {/* Rute admin */}
                        <Route path="/admin" element={
                            <AdminRoute><AdminLayout /></AdminRoute>
                        }>
                            <Route index element={<Dashboard />} />
                            <Route path="products" element={<AdminProducts />} />
                            <Route path="brands" element={<AdminBrands />} />
                            <Route path="categories" element={<AdminCategories />} />
                            <Route path="padel-rackets" element={<AdminPadelRackets />} />
                            <Route path="evaluation" element={<AdminEvaluation />} />
                            <Route path="buyback-requests" element={<AdminBuybackRequests />} />
                        </Route>
                    </Route>
                </Routes>
            </AuthProvider>
        </BrowserRouter>
    );
}

createRoot(document.getElementById('app')).render(<App />);
