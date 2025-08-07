import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

interface Program {
    id: number;
    name: string;
    type: string;
    category: string;
    branch: string;
    commission_rate: number;
}

interface Props {
    programs: Program[];
    [key: string]: unknown;
}

export default function AffiliateRegistration({ programs }: Props) {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        whatsapp: '',
        instagram: '',
        city: '',
        address: '',
        bank_name: '',
        bank_account_number: '',
        bank_account_name: '',
        ewallet_type: '',
        ewallet_number: '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/affiliate');
    };

    const programTypes = {
        online: { icon: '💻', color: 'bg-blue-100 text-blue-800' },
        offline: { icon: '🏢', color: 'bg-green-100 text-green-800' },
        group: { icon: '👥', color: 'bg-purple-100 text-purple-800' },
        branch: { icon: '🌍', color: 'bg-orange-100 text-orange-800' },
    };

    return (
        <>
            <Head title="Become an Affiliate - English Booster" />
            
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-green-50">
                {/* Header */}
                <header className="bg-white/90 backdrop-blur-sm border-b border-gray-200">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center h-16">
                            <Link href="/" className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-gradient-to-r from-blue-600 to-green-600 rounded-lg flex items-center justify-center">
                                    <span className="text-white font-bold text-lg">EB</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900">English Booster</h1>
                                    <p className="text-sm text-gray-500">Affiliate Registration</p>
                                </div>
                            </Link>
                            <Link href="/">
                                <Button variant="outline">← Back to Home</Button>
                            </Link>
                        </div>
                    </div>
                </header>

                <div className="py-12">
                    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                        {/* Header Section */}
                        <div className="text-center mb-12">
                            <h1 className="text-4xl font-bold text-gray-900 mb-4">
                                🎯 Join Our Affiliate Program
                            </h1>
                            <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                                Start earning generous commissions by promoting English Booster courses. 
                                Fill out the form below to become our partner.
                            </p>
                        </div>

                        {/* Available Programs */}
                        <div className="bg-white rounded-xl shadow-lg p-8 mb-8">
                            <h2 className="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <span className="mr-2">🎓</span>
                                Available Programs & Commission Rates
                            </h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                {Object.entries(
                                    programs.reduce((acc, program) => {
                                        if (!acc[program.type]) {
                                            acc[program.type] = [];
                                        }
                                        acc[program.type].push(program);
                                        return acc;
                                    }, {} as Record<string, Program[]>)
                                ).map(([type, programsOfType]) => (
                                    <div key={type} className="bg-gray-50 rounded-lg p-4">
                                        <div className="flex items-center mb-3">
                                            <span className="text-2xl mr-2">
                                                {programTypes[type as keyof typeof programTypes]?.icon || '📚'}
                                            </span>
                                            <h3 className="font-semibold text-gray-900 capitalize">
                                                {type} Programs
                                            </h3>
                                        </div>
                                        <div className="space-y-2">
                                            {programsOfType.slice(0, 3).map((program) => (
                                                <div key={program.id} className="flex justify-between items-center text-sm">
                                                    <span className="text-gray-600">{program.name}</span>
                                                    <span className={`px-2 py-1 rounded-full text-xs font-medium ${
                                                        programTypes[type as keyof typeof programTypes]?.color || 'bg-gray-100 text-gray-800'
                                                    }`}>
                                                        {program.commission_rate}%
                                                    </span>
                                                </div>
                                            ))}
                                            {programsOfType.length > 3 && (
                                                <p className="text-xs text-gray-500">
                                                    +{programsOfType.length - 3} more programs
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Registration Form */}
                        <div className="bg-white rounded-xl shadow-lg">
                            <div className="p-8">
                                <h2 className="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                    <span className="mr-2">📝</span>
                                    Affiliate Registration Form
                                </h2>

                                <form onSubmit={handleSubmit} className="space-y-6">
                                    {/* Personal Information */}
                                    <div>
                                        <h3 className="text-lg font-semibold text-gray-900 mb-4">
                                            👤 Personal Information
                                        </h3>
                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label htmlFor="name" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Full Name *
                                                </label>
                                                <input
                                                    id="name"
                                                    type="text"
                                                    value={data.name}
                                                    onChange={(e) => setData('name', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    required
                                                />
                                                {errors.name && <p className="mt-1 text-sm text-red-600">{errors.name}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Email Address *
                                                </label>
                                                <input
                                                    id="email"
                                                    type="email"
                                                    value={data.email}
                                                    onChange={(e) => setData('email', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    required
                                                />
                                                {errors.email && <p className="mt-1 text-sm text-red-600">{errors.email}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="phone" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Phone Number
                                                </label>
                                                <input
                                                    id="phone"
                                                    type="text"
                                                    value={data.phone}
                                                    onChange={(e) => setData('phone', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="e.g., 081234567890"
                                                />
                                                {errors.phone && <p className="mt-1 text-sm text-red-600">{errors.phone}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="whatsapp" className="block text-sm font-medium text-gray-700 mb-2">
                                                    WhatsApp Number
                                                </label>
                                                <input
                                                    id="whatsapp"
                                                    type="text"
                                                    value={data.whatsapp}
                                                    onChange={(e) => setData('whatsapp', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="e.g., 081234567890"
                                                />
                                                {errors.whatsapp && <p className="mt-1 text-sm text-red-600">{errors.whatsapp}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="instagram" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Instagram Handle
                                                </label>
                                                <input
                                                    id="instagram"
                                                    type="text"
                                                    value={data.instagram}
                                                    onChange={(e) => setData('instagram', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="@yourusername"
                                                />
                                                {errors.instagram && <p className="mt-1 text-sm text-red-600">{errors.instagram}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="city" className="block text-sm font-medium text-gray-700 mb-2">
                                                    City
                                                </label>
                                                <input
                                                    id="city"
                                                    type="text"
                                                    value={data.city}
                                                    onChange={(e) => setData('city', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                />
                                                {errors.city && <p className="mt-1 text-sm text-red-600">{errors.city}</p>}
                                            </div>
                                        </div>

                                        <div className="mt-6">
                                            <label htmlFor="address" className="block text-sm font-medium text-gray-700 mb-2">
                                                Complete Address
                                            </label>
                                            <textarea
                                                id="address"
                                                rows={3}
                                                value={data.address}
                                                onChange={(e) => setData('address', e.target.value)}
                                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            />
                                            {errors.address && <p className="mt-1 text-sm text-red-600">{errors.address}</p>}
                                        </div>
                                    </div>

                                    {/* Payment Information */}
                                    <div>
                                        <h3 className="text-lg font-semibold text-gray-900 mb-4">
                                            💳 Payment Information
                                        </h3>
                                        <p className="text-sm text-gray-600 mb-4">
                                            Provide your preferred payout method. You can add multiple methods later.
                                        </p>
                                        
                                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                            <div>
                                                <label htmlFor="bank_name" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Bank Name
                                                </label>
                                                <select
                                                    id="bank_name"
                                                    value={data.bank_name}
                                                    onChange={(e) => setData('bank_name', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                >
                                                    <option value="">Select Bank</option>
                                                    <option value="BCA">BCA</option>
                                                    <option value="BRI">BRI</option>
                                                    <option value="BNI">BNI</option>
                                                    <option value="Mandiri">Mandiri</option>
                                                    <option value="CIMB Niaga">CIMB Niaga</option>
                                                    <option value="Danamon">Danamon</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                                {errors.bank_name && <p className="mt-1 text-sm text-red-600">{errors.bank_name}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="bank_account_number" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Account Number
                                                </label>
                                                <input
                                                    id="bank_account_number"
                                                    type="text"
                                                    value={data.bank_account_number}
                                                    onChange={(e) => setData('bank_account_number', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                />
                                                {errors.bank_account_number && <p className="mt-1 text-sm text-red-600">{errors.bank_account_number}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="bank_account_name" className="block text-sm font-medium text-gray-700 mb-2">
                                                    Account Holder Name
                                                </label>
                                                <input
                                                    id="bank_account_name"
                                                    type="text"
                                                    value={data.bank_account_name}
                                                    onChange={(e) => setData('bank_account_name', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                />
                                                {errors.bank_account_name && <p className="mt-1 text-sm text-red-600">{errors.bank_account_name}</p>}
                                            </div>
                                        </div>

                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label htmlFor="ewallet_type" className="block text-sm font-medium text-gray-700 mb-2">
                                                    E-Wallet Type (Optional)
                                                </label>
                                                <select
                                                    id="ewallet_type"
                                                    value={data.ewallet_type}
                                                    onChange={(e) => setData('ewallet_type', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                >
                                                    <option value="">Select E-Wallet</option>
                                                    <option value="GoPay">GoPay</option>
                                                    <option value="OVO">OVO</option>
                                                    <option value="DANA">DANA</option>
                                                    <option value="ShopeePay">ShopeePay</option>
                                                    <option value="LinkAja">LinkAja</option>
                                                </select>
                                                {errors.ewallet_type && <p className="mt-1 text-sm text-red-600">{errors.ewallet_type}</p>}
                                            </div>

                                            <div>
                                                <label htmlFor="ewallet_number" className="block text-sm font-medium text-gray-700 mb-2">
                                                    E-Wallet Phone Number
                                                </label>
                                                <input
                                                    id="ewallet_number"
                                                    type="text"
                                                    value={data.ewallet_number}
                                                    onChange={(e) => setData('ewallet_number', e.target.value)}
                                                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="081234567890"
                                                />
                                                {errors.ewallet_number && <p className="mt-1 text-sm text-red-600">{errors.ewallet_number}</p>}
                                            </div>
                                        </div>
                                    </div>

                                    {/* Terms & Conditions */}
                                    <div className="bg-gray-50 rounded-lg p-6">
                                        <h3 className="text-lg font-semibold text-gray-900 mb-3">
                                            📋 Terms & Conditions
                                        </h3>
                                        <ul className="text-sm text-gray-600 space-y-2">
                                            <li>• You must be 18 years or older to participate in our affiliate program</li>
                                            <li>• All applications are subject to manual review and approval</li>
                                            <li>• Commission rates may vary by program type and performance tier</li>
                                            <li>• Minimum payout threshold is Rp 100,000</li>
                                            <li>• Self-referrals and fraudulent activities are strictly prohibited</li>
                                            <li>• We reserve the right to suspend accounts for policy violations</li>
                                        </ul>
                                    </div>

                                    {/* Submit Button */}
                                    <div className="flex items-center justify-center pt-6">
                                        <Button
                                            type="submit"
                                            disabled={processing}
                                            size="lg"
                                            className="bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 text-white px-8"
                                        >
                                            {processing ? (
                                                <>
                                                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Processing...
                                                </>
                                            ) : (
                                                <>
                                                    🚀 Submit Registration
                                                </>
                                            )}
                                        </Button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}