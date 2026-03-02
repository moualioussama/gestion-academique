<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé de notes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            margin: 0 auto;
            max-width: 800px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #1f2937;
        }
        .student-info {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        .student-info p {
            margin: 8px 0;
            color: #374151;
        }
        .student-info strong {
            color: #1f2937;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .stats {
            background-color: #dbeafe;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .stats p {
            margin: 8px 0;
            color: #1e40af;
        }
        .mention {
            font-size: 18px;
            font-weight: bold;
            color: #059669;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #d1d5db;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Relevé de Notes</h1>
            <p>Établissement d'Enseignement</p>
        </div>

        <div class="student-info">
            <p><strong>Étudiant :</strong> {{ $etudiant->prenom }} {{ $etudiant->nom }}</p>
            <p><strong>Email :</strong> {{ $etudiant->email }}</p>
            <p><strong>Classe :</strong> {{ $etudiant->classe->nom ?? 'Non définie' }}</p>
            <p><strong>Âge :</strong> {{ $etudiant->age }} ans</p>
        </div>

        @if($matieres->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Coefficient</th>
                    <th>Note</th>
                    <th>Note Pondérée</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matieres as $matiere)
                <tr>
                    <td>{{ $matiere->nom }}</td>
                    <td style="text-align: center;">{{ $matiere->coefficient }}</td>
                    <td style="text-align: center;">
                        @if($matiere->pivot->note !== null)
                            {{ round($matiere->pivot->note, 2) }}/20
                        @else
                            —
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($matiere->pivot->note !== null)
                            {{ round($matiere->pivot->note * $matiere->coefficient, 2) }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="stats">
            <p><strong>Moyenne Générale :</strong> {{ round($moyenne ?? 0, 2) }}/20</p>
            <p><strong>Mention :</strong> <span class="mention">{{ $mention }}</span></p>
            @if($moyenne >= 10)
                <p style="color: #059669;"><strong>✓ ADMIS</strong></p>
            @else
                <p style="color: #dc2626;"><strong>✗ AJOURNÉ</strong></p>
            @endif
        </div>

        <div class="footer">
            <p>Document généré le {{ date('d/m/Y à H:i') }}</p>
            <p>Ce document est confidentiel et à usage exclusif de l'étudiant et de ses parents.</p>
        </div>
    </div>
</body>
</html>
