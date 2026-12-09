{{-- Props: data (array data terstruktur schema.org). Dicetak sebagai JSON-LD untuk mesin pencari; tanda < dan > di-escape agar aman di dalam <script> --}}
@props(['data'])

<script type="application/ld+json">@json($data, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
