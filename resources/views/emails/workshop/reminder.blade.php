<x-mail::message>
# Promemoria Workshop

Ciao,

Ti ricordiamo che il workshop **{{ $workshop->title }}** a cui sei iscritto inizierà domani.

**Data e Ora Inizio:** {{ $workshop->scheduled_at->format('d/m/Y H:i') }}
**Data e Ora Fine:** {{ $workshop->ends_at->format('d/m/Y H:i') }}

Non mancare!

Grazie,<br>
{{ config('app.name') }}
</x-mail::message>
