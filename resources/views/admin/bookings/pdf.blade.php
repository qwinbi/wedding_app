<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Invoice - {{ $booking->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #e53e3e; padding-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #e53e3e; }
        .invoice-title { font-size: 20px; margin: 10px 0; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 18px; font-weight: bold; color: #e53e3e; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .info-item { margin-bottom: 8px; }
        .label { font-weight: bold; color: #666; }
        .value { color: #333; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fef3cd; color: #8a6d3b; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .amount { font-size: 18px; font-weight: bold; color: #e53e3e; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #ddd; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">WeddingPortfolio</div>
        <div class="invoice-title">Booking Invoice</div>
        <div>Booking ID: #{{ $booking->id }}</div>
        <div>Generated: {{ now()->format('F d, Y H:i') }}</div>
    </div>

    <div class="info-grid">
        <!-- Client Information -->
        <div class="section">
            <div class="section-title">Client Information</div>
            <div class="info-item">
                <span class="label">Name:</span>
                <span class="value">{{ $booking->client->nama }}</span>
            </div>
            <div class="info-item">
                <span class="label">Email:</span>
                <span class="value">{{ $booking->client->email ?: 'Not provided' }}</span>
            </div>
            <div class="info-item">
                <span class="label">Phone:</span>
                <span class="value">{{ $booking->client->nomor_telepon }}</span>
            </div>
            <div class="info-item">
                <span class="label">Location:</span>
                <span class="value">{{ $booking->client->lokasi }}</span>
            </div>
        </div>

        <!-- Booking Information -->
        <div class="section">
            <div class="section-title">Booking Information</div>
            <div class="info-item">
                <span class="label">Package:</span>
                <span class="value">{{ $booking->paket_vendor }}</span>
            </div>
            <div class="info-item">
                <span class="label">Event Date:</span>
                <span class="value">{{ $booking->tanggal_event->format('F d, Y') }}</span>
            </div>
            <div class="info-item">
                <span class="label">Status:</span>
                <span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="info-item">
                <span class="label">Total Amount:</span>
                <span class="value amount">Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Notes -->
    <div class="section">
        <div class="section-title">Additional Notes</div>
        <div class="info-item">
            <span class="value">{{ $booking->catatan ?: 'No additional notes provided.' }}</span>
        </div>
    </div>

    <!-- Client Notes -->
    @if($booking->client->catatan)
    <div class="section">
        <div class="section-title">Client Notes</div>
        <div class="info-item">
            <span class="value">{{ $booking->client->catatan }}</span>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>Thank you for choosing WeddingPortfolio for your special day!</p>
        <p>Contact: +62 812-3456-7890 | Email: hello@weddingportfolio.com</p>
        <p>This is an automated invoice generated on {{ now()->format('F d, Y') }}</p>
    </div>
</body>
</html>