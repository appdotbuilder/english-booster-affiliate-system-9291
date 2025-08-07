import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

export default function Welcome() {
    return (
        <>
            <Head title="English Booster Affiliate System" />
            
            <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-green-50">
                {/* Header */}
                <header className="bg-white/90 backdrop-blur-sm border-b border-gray-200 sticky top-0 z-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center h-16">
                            <div className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-gradient-to-r from-blue-600 to-green-600 rounded-lg flex items-center justify-center">
                                    <span className="text-white font-bold text-lg">EB</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900">English Booster</h1>
                                    <p className="text-sm text-gray-500">Affiliate System</p>
                                </div>
                            </div>
                            <div className="flex items-center space-x-4">
                                <Link href="/login">
                                    <Button variant="outline">Partner Login</Button>
                                </Link>
                                <Link href="/register">
                                    <Button>Join Now</Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="relative py-20 px-4 sm:px-6 lg:px-8">
                    <div className="max-w-7xl mx-auto">
                        <div className="text-center">
                            <h1 className="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                                🚀 Earn with
                                <span className="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-green-600">
                                    {' '}English Booster
                                </span>
                            </h1>
                            <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                                Join our affiliate program and earn generous commissions by promoting 
                                English language courses to students worldwide. Professional tracking, 
                                real-time analytics, and instant payouts.
                            </p>
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link href="/affiliate/register">
                                    <Button size="lg" className="bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700">
                                        🎯 Become an Affiliate
                                    </Button>
                                </Link>
                                <Link href="/affiliate">
                                    <Button size="lg" variant="outline">
                                        📊 View Dashboard
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Features Section */}
                <section className="py-20 bg-white/50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                💎 Why Choose Our Affiliate Program?
                            </h2>
                            <p className="text-lg text-gray-600">
                                Everything you need to succeed as an English Booster affiliate
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {/* Feature 1 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">📈</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    Real-Time Analytics
                                </h3>
                                <p className="text-gray-600">
                                    Track clicks, conversions, and earnings in real-time with our advanced 
                                    analytics dashboard. Know exactly how your campaigns are performing.
                                </p>
                            </div>

                            {/* Feature 2 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">💰</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    High Commission Rates
                                </h3>
                                <p className="text-gray-600">
                                    Earn up to 25% commission on every sale. Tiered rewards system with 
                                    higher rates for top performers. Multiple payout methods available.
                                </p>
                            </div>

                            {/* Feature 3 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">🎨</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    Marketing Materials
                                </h3>
                                <p className="text-gray-600">
                                    Access professionally designed banners, social media posts, QR codes, 
                                    and promotional content to boost your conversion rates.
                                </p>
                            </div>

                            {/* Feature 4 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">🔗</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    Smart Tracking Links
                                </h3>
                                <p className="text-gray-600">
                                    Generate unique tracking links for different campaigns. Advanced 
                                    attribution models ensure you get credit for every conversion.
                                </p>
                            </div>

                            {/* Feature 5 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">🎟️</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    Exclusive Coupons
                                </h3>
                                <p className="text-gray-600">
                                    Get personalized discount coupons tied to your affiliate account. 
                                    Boost sales with exclusive offers for your audience.
                                </p>
                            </div>

                            {/* Feature 6 */}
                            <div className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                                <div className="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                                    <span className="text-2xl">🛡️</span>
                                </div>
                                <h3 className="text-xl font-semibold text-gray-900 mb-3">
                                    Anti-Fraud Protection
                                </h3>
                                <p className="text-gray-600">
                                    Advanced fraud detection system ensures fair play and protects against 
                                    self-referrals and duplicate transactions.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Programs Section */}
                <section className="py-20 bg-gray-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                🎓 English Booster Programs
                            </h2>
                            <p className="text-lg text-gray-600">
                                Promote a wide range of English courses for different audiences
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            {/* Online Programs */}
                            <div className="bg-white rounded-lg p-6 shadow-md">
                                <h3 className="text-lg font-semibold text-blue-600 mb-3">💻 Online Programs</h3>
                                <ul className="text-sm text-gray-600 space-y-2">
                                    <li>• Kids English</li>
                                    <li>• Teen English</li>
                                    <li>• TOEFL Preparation</li>
                                    <li>• Easy Peasy Course</li>
                                    <li>• Private Tutoring</li>
                                    <li>• General English</li>
                                    <li>• Speaking Booster</li>
                                    <li>• Grammar Booster</li>
                                </ul>
                            </div>

                            {/* Offline Programs */}
                            <div className="bg-white rounded-lg p-6 shadow-md">
                                <h3 className="text-lg font-semibold text-green-600 mb-3">🏢 Offline (Kediri)</h3>
                                <ul className="text-sm text-gray-600 space-y-2">
                                    <li>• 2-week Package</li>
                                    <li>• 1-month Package</li>
                                    <li>• 2-month Package</li>
                                    <li>• 3-month Package</li>
                                    <li>• TOEFL Course</li>
                                    <li>• RPL Program</li>
                                    <li>• Kapal Pesiar</li>
                                </ul>
                            </div>

                            {/* Group Programs */}
                            <div className="bg-white rounded-lg p-6 shadow-md">
                                <h3 className="text-lg font-semibold text-purple-600 mb-3">👥 Group Programs</h3>
                                <ul className="text-sm text-gray-600 space-y-2">
                                    <li>• English Trip</li>
                                    <li>• Special English Day</li>
                                    <li>• Tutor Visit</li>
                                    <li>• School Partnerships</li>
                                    <li>• Institution Programs</li>
                                </ul>
                            </div>

                            {/* Branch Programs */}
                            <div className="bg-white rounded-lg p-6 shadow-md">
                                <h3 className="text-lg font-semibold text-orange-600 mb-3">🌍 Branch Programs</h3>
                                <ul className="text-sm text-gray-600 space-y-2">
                                    <li><strong>Malang:</strong> All levels</li>
                                    <li><strong>Sidoarjo:</strong> All levels</li>
                                    <li><strong>Nganjuk:</strong> All levels</li>
                                    <li>• Cilukba (Pre-school)</li>
                                    <li>• Hompimpa (SD)</li>
                                    <li>• Hip Hip Hurray (SMP)</li>
                                    <li>• Insight Out (SMA)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                {/* CTA Section */}
                <section className="py-20 bg-gradient-to-r from-blue-600 to-green-600">
                    <div className="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                        <h2 className="text-3xl md:text-4xl font-bold text-white mb-6">
                            🚀 Ready to Start Earning?
                        </h2>
                        <p className="text-xl text-blue-100 mb-8">
                            Join thousands of successful affiliates promoting English Booster courses. 
                            Start earning commissions today with our comprehensive affiliate program.
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            <Link href="/affiliate/register">
                                <Button size="lg" className="bg-white text-blue-600 hover:bg-gray-100">
                                    🎯 Register as Affiliate
                                </Button>
                            </Link>
                            <Button size="lg" variant="outline" className="border-white text-white hover:bg-white/10">
                                📞 Contact Us
                            </Button>
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-16">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div className="col-span-1 md:col-span-2">
                                <div className="flex items-center space-x-3 mb-4">
                                    <div className="w-10 h-10 bg-gradient-to-r from-blue-600 to-green-600 rounded-lg flex items-center justify-center">
                                        <span className="text-white font-bold text-lg">EB</span>
                                    </div>
                                    <div>
                                        <h3 className="text-xl font-bold">English Booster</h3>
                                        <p className="text-gray-400">Affiliate Marketing System</p>
                                    </div>
                                </div>
                                <p className="text-gray-300 mb-4 max-w-md">
                                    Empowering English learners worldwide through comprehensive courses 
                                    and rewarding affiliate partnerships.
                                </p>
                                <div className="text-sm text-gray-400">
                                    <p>📍 Jl. Asparaga No.100, Tegalsari, Tulungrejo</p>
                                    <p>   Pare, Kediri, East Java</p>
                                    <p>📱 WhatsApp: 0822-3105-0500</p>
                                    <p>📸 Instagram: @kampunginggrisbooster</p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 className="text-lg font-semibold mb-4">Quick Links</h4>
                                <ul className="space-y-2 text-gray-300">
                                    <li><Link href="/affiliate/register" className="hover:text-white">Become Affiliate</Link></li>
                                    <li><Link href="/affiliate" className="hover:text-white">Partner Portal</Link></li>
                                    <li><Link href="/programs" className="hover:text-white">Our Programs</Link></li>
                                    <li><Link href="/marketing-materials" className="hover:text-white">Marketing Materials</Link></li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 className="text-lg font-semibold mb-4">Support</h4>
                                <ul className="space-y-2 text-gray-300">
                                    <li><Link href="/help" className="hover:text-white">Help Center</Link></li>
                                    <li><Link href="/contact" className="hover:text-white">Contact Us</Link></li>
                                    <li><Link href="/terms" className="hover:text-white">Terms of Service</Link></li>
                                    <li><Link href="/privacy" className="hover:text-white">Privacy Policy</Link></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div className="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                            <p>&copy; 2024 English Booster Affiliate System. All rights reserved.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}