import React from 'react';
import { Head } from '@inertiajs/react';
import { AppShell } from '@/components/app-shell';
import { Button } from '@/components/ui/button';

interface AffiliateStats {
    totalAffiliates: number;
    approvedAffiliates: number;
    pendingAffiliates: number;
    totalPrograms: number;
    clickStats: number;
    conversionStats: number;
    totalCommissions: number;
}

interface Conversion {
    id: number;
    conversion_code: string;
    customer_name: string;
    order_value: number;
    commission_amount: number;
    status: string;
    converted_at: string;
    affiliate: {
        name: string;
        affiliate_code: string;
    };
    program: {
        name: string;
        type: string;
    };
}

interface TopAffiliate {
    id: number;
    name: string;
    affiliate_code: string;
    total_earnings: number;
    total_conversions: number;
    performance_tier: string;
}

interface MarketingMaterial {
    id: number;
    title: string;
    description: string;
    type: string;
    download_count: number;
}

interface Props {
    stats: AffiliateStats;
    recentConversions: Conversion[];
    topAffiliates: TopAffiliate[];
    featuredMaterials: MarketingMaterial[];
    success?: string;
    affiliateCode?: string;
    [key: string]: unknown;
}

export default function AffiliateDashboard({ 
    stats, 
    recentConversions, 
    topAffiliates, 
    featuredMaterials,
    success,
    affiliateCode 
}: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(amount);
    };

    const getTierColor = (tier: string) => {
        switch (tier) {
            case 'platinum': return 'bg-purple-100 text-purple-800';
            case 'gold': return 'bg-yellow-100 text-yellow-800';
            case 'silver': return 'bg-gray-100 text-gray-800';
            default: return 'bg-orange-100 text-orange-800';
        }
    };

    return (
        <AppShell>
            <Head title="Affiliate Dashboard - English Booster" />
            
            <div className="p-6 max-w-7xl mx-auto">
                {/* Header */}
                <div className="mb-8">
                    <h1 className="text-3xl font-bold text-gray-900 mb-2">
                        🚀 English Booster Affiliate Dashboard
                    </h1>
                    <p className="text-gray-600">
                        Comprehensive affiliate marketing management system
                    </p>
                </div>

                {/* Success Message */}
                {success && (
                    <div className="mb-8 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div className="flex items-center">
                            <span className="text-2xl mr-3">✅</span>
                            <div>
                                <p className="text-green-800 font-medium">{success}</p>
                                {affiliateCode && (
                                    <p className="text-green-600 text-sm mt-1">
                                        Your affiliate code: <strong>{affiliateCode}</strong>
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {/* Stats Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div className="bg-white rounded-xl p-6 shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Total Affiliates</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.totalAffiliates}</p>
                            </div>
                            <div className="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <span className="text-2xl">👥</span>
                            </div>
                        </div>
                        <div className="mt-4 flex items-center text-sm">
                            <span className="text-green-600 font-medium">
                                {stats.approvedAffiliates} approved
                            </span>
                            <span className="text-gray-400 mx-2">•</span>
                            <span className="text-yellow-600 font-medium">
                                {stats.pendingAffiliates} pending
                            </span>
                        </div>
                    </div>

                    <div className="bg-white rounded-xl p-6 shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Active Programs</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.totalPrograms}</p>
                            </div>
                            <div className="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <span className="text-2xl">🎓</span>
                            </div>
                        </div>
                        <p className="mt-4 text-sm text-gray-600">
                            Online, offline, group & branch programs
                        </p>
                    </div>

                    <div className="bg-white rounded-xl p-6 shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Monthly Clicks</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.clickStats.toLocaleString()}</p>
                            </div>
                            <div className="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <span className="text-2xl">👆</span>
                            </div>
                        </div>
                        <p className="mt-4 text-sm text-gray-600">
                            {stats.conversionStats} conversions this month
                        </p>
                    </div>

                    <div className="bg-white rounded-xl p-6 shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Total Commissions</p>
                                <p className="text-3xl font-bold text-gray-900">
                                    {formatCurrency(stats.totalCommissions)}
                                </p>
                            </div>
                            <div className="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <span className="text-2xl">💰</span>
                            </div>
                        </div>
                        <p className="mt-4 text-sm text-green-600 font-medium">
                            Total paid to affiliates
                        </p>
                    </div>
                </div>

                {/* Main Content Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                    {/* Recent Conversions */}
                    <div className="lg:col-span-2">
                        <div className="bg-white rounded-xl shadow-sm border">
                            <div className="p-6 border-b border-gray-200">
                                <h2 className="text-xl font-semibold text-gray-900 flex items-center">
                                    <span className="mr-2">📈</span>
                                    Recent Conversions
                                </h2>
                            </div>
                            <div className="p-6">
                                {recentConversions.length > 0 ? (
                                    <div className="space-y-4">
                                        {recentConversions.map((conversion) => (
                                            <div key={conversion.id} className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                                <div>
                                                    <h3 className="font-medium text-gray-900">
                                                        {conversion.customer_name}
                                                    </h3>
                                                    <p className="text-sm text-gray-600">
                                                        {conversion.program.name} • {conversion.affiliate.name}
                                                    </p>
                                                    <p className="text-xs text-gray-500">
                                                        {new Date(conversion.converted_at).toLocaleDateString('id-ID')}
                                                    </p>
                                                </div>
                                                <div className="text-right">
                                                    <p className="font-medium text-gray-900">
                                                        {formatCurrency(conversion.order_value)}
                                                    </p>
                                                    <p className="text-sm text-green-600">
                                                        Commission: {formatCurrency(conversion.commission_amount)}
                                                    </p>
                                                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded-full ${
                                                        conversion.status === 'approved' 
                                                            ? 'bg-green-100 text-green-800'
                                                            : 'bg-yellow-100 text-yellow-800'
                                                    }`}>
                                                        {conversion.status}
                                                    </span>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <p className="text-gray-500 text-center py-8">
                                        No recent conversions found
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Top Affiliates */}
                    <div>
                        <div className="bg-white rounded-xl shadow-sm border">
                            <div className="p-6 border-b border-gray-200">
                                <h2 className="text-xl font-semibold text-gray-900 flex items-center">
                                    <span className="mr-2">🏆</span>
                                    Top Affiliates
                                </h2>
                            </div>
                            <div className="p-6">
                                {topAffiliates.length > 0 ? (
                                    <div className="space-y-4">
                                        {topAffiliates.map((affiliate, index) => (
                                            <div key={affiliate.id} className="flex items-center justify-between">
                                                <div className="flex items-center space-x-3">
                                                    <span className="text-lg">
                                                        {index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '🔥'}
                                                    </span>
                                                    <div>
                                                        <h3 className="font-medium text-gray-900">
                                                            {affiliate.name}
                                                        </h3>
                                                        <p className="text-sm text-gray-600">
                                                            {affiliate.affiliate_code}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div className="text-right">
                                                    <p className="font-medium text-gray-900">
                                                        {formatCurrency(affiliate.total_earnings)}
                                                    </p>
                                                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded-full ${getTierColor(affiliate.performance_tier)}`}>
                                                        {affiliate.performance_tier}
                                                    </span>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <p className="text-gray-500 text-center py-8">
                                        No affiliates found
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Marketing Materials */}
                <div className="bg-white rounded-xl shadow-sm border">
                    <div className="p-6 border-b border-gray-200">
                        <div className="flex items-center justify-between">
                            <h2 className="text-xl font-semibold text-gray-900 flex items-center">
                                <span className="mr-2">🎨</span>
                                Featured Marketing Materials
                            </h2>
                            <Button variant="outline" size="sm">
                                View All Materials
                            </Button>
                        </div>
                    </div>
                    <div className="p-6">
                        {featuredMaterials.length > 0 ? (
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                {featuredMaterials.map((material) => (
                                    <div key={material.id} className="p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition-colors">
                                        <h3 className="font-medium text-gray-900 mb-2">
                                            {material.title}
                                        </h3>
                                        <p className="text-sm text-gray-600 mb-3">
                                            {material.description}
                                        </p>
                                        <div className="flex items-center justify-between">
                                            <span className="inline-flex px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                                {material.type}
                                            </span>
                                            <div className="flex items-center text-sm text-gray-500">
                                                <span className="mr-1">⬇️</span>
                                                {material.download_count}
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="text-gray-500 text-center py-8">
                                No marketing materials available
                            </p>
                        )}
                    </div>
                </div>

                {/* Quick Actions */}
                <div className="mt-8">
                    <div className="bg-gradient-to-r from-blue-500 to-green-500 rounded-xl p-6 text-white">
                        <h2 className="text-2xl font-bold mb-4">🚀 Quick Actions</h2>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <Button 
                                className="bg-white/20 hover:bg-white/30 text-white border-white/30"
                                variant="outline"
                            >
                                📝 Register New Affiliate
                            </Button>
                            <Button 
                                className="bg-white/20 hover:bg-white/30 text-white border-white/30"
                                variant="outline"
                            >
                                📊 View Analytics
                            </Button>
                            <Button 
                                className="bg-white/20 hover:bg-white/30 text-white border-white/30"
                                variant="outline"
                            >
                                💳 Process Payouts
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </AppShell>
    );
}