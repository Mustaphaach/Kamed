<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Devis {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; color: #333; }
        .header { background: #144586; color: white; padding: 30px; text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 28px; margin-bottom: 10px; }
        .header p { font-size: 14px; }
        .container { padding: 0 40px; }
        .info-grid { display: table; width: 100%; margin-bottom: 30px; }
        .info-col { display: table-cell; width: 50%; vertical-align: top; padding: 15px; }
        .info-col h3 { color: #144586; font-size: 14px; margin-bottom: 10px; border-bottom: 2px solid #144586; padding-bottom: 5px; }
        .info-col p { margin: 5px 0; line-height: 1.6; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th { background: #144586; color: white; padding: 12px; text-align: left; font-size: 11px; }
        .table td { padding: 10px; border-bottom: 1px solid #ddd; }
        .table tr:last-child td { border-bottom: none; }
        .totals { margin-top: 20px; float: right; width: 300px; }
        .totals tr td { padding: 8px; }
        .totals tr:last-child { background: #144586; color: white; font-weight: bold; font-size: 16px; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 2px solid #144586; text-align: center; font-size: 10px; color: #666; }
        .status-badge { display: inline-block; padding: 5px 15px; border-radius: 15px; font-size: 10px; font-weight: bold; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-confirmed { background: #DBEAFE; color: #1E40AF; }
        .status-completed { background: #D1FAE5; color: #065F46; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>DEVIS / FACTURE PROFORMA</h1>
        <p>N° {{ $order->order_number }}</p>
        <p>Date: {{ $order->created_at->format('d/m/Y') }}</p>
    </div>

    <div class="container">
        <!-- Company & Customer Info -->
        <div class="info-grid">
            <div class="info-col">
                <h3>KAMED GROUPE</h3>
                <p><strong>Transport & Distribution</strong></p>
                <p>Adresse: [Votre adresse]</p>
                <p>Tél: [Votre téléphone]</p>
                <p>Email: contact@kamed.tn</p>
                <p>TVA: [Numéro TVA]</p>
            </div>
            <div class="info-col">
                <h3>CLIENT</h3>
                <p><strong>{{ $order->customer_name }}</strong></p>
                <p>Email: {{ $order->customer_email }}</p>
                <p>Tél: {{ $order->customer_phone }}</p>
                <p><strong>Adresse de livraison:</strong></p>
                <p>{{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Status -->
        <p style="margin-bottom: 20px;">
            <strong>Statut:</strong> 
            <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
        </p>

        <!-- Items Table -->
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50%;">PRODUIT</th>
                    <th style="width: 15%;">PRIX UNITAIRE</th>
                    <th style="width: 10%;">QTÉ</th>
                    <th style="width: 25%; text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            @if($item->product)
                                <br><small style="color: #666;">{{ $item->product->category->name ?? '' }}</small>
                            @endif
                        </td>
                        <td>{{ number_format($item->price, 2) }} MAD</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($item->subtotal, 2) }} MAD</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <table class="totals">
            <tr>
                <td><strong>Sous-total HT:</strong></td>
                <td style="text-align: right;">{{ number_format($order->subtotal, 2) }} MAD</td>
            </tr>
            <tr>
                <td><strong>TVA (20%):</strong></td>
                <td style="text-align: right;">{{ number_format($order->tax, 2) }} MAD</td>
            </tr>
            <tr>
                <td><strong>TOTAL TTC:</strong></td>
                <td style="text-align: right;">{{ number_format($order->total, 2) }} MAD</td>
            </tr>
        </table>

        <div style="clear: both;"></div>

        <!-- Payment Terms -->
        <div style="margin-top: 40px; padding: 15px; background: #F3F4F6; border-left: 4px solid #144586;">
            <p><strong>Conditions de paiement:</strong> Paiement à la livraison</p>
            <p><strong>Délai de livraison:</strong> 2-3 jours ouvrables</p>
            <p><strong>Validité du devis:</strong> 30 jours</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>KAMED GROUPE</strong> - Transport & Distribution</p>
            <p>Merci de votre confiance | www.kamed.tn | contact@kamed.tn</p>
            <p style="margin-top: 10px; font-size: 9px;">
                Document généré le {{ now()->format('d/m/Y à H:i') }}
            </p>
        </div>
    </div>
</body>
</html>
