<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// model Client
class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'civilite',
        'nom',
        'prenom',
        'photo',
        'sigle',
        'raisonSociale',
        'logo',
        'telephone',
        'parent',
        'numerocompte',
        'email',
        'adresse',
        'domaine',
        'statutCredit',
        'sommeil',
        'type_client_id',
        'agent_id',
        'credit',
        'filleulFisc',
        'departement_id',
        'bordereau_receit'
    ];

    public function typeclient()
    {
        return $this->belongsTo(TypeClient::class, 'type_client_id', 'id');
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'id');
    }

    public function _Zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id', 'id');
    }

    public function vente()
    {
        return $this->hasMany(Vente::class, "client_id");
    }

    public function commandeclients()
    {
        return $this->hasMany(CommandeClient::class, 'client_id', 'id');
    }

    public function compteClients()
    {
        return $this->hasMany(CompteClient::class, 'client_id', 'id');
    }

    public function agents()
    {
        return $this->belongsTo(Agent::class, 'portefeuille');
    }

    public function getFilleulFiscAttribute($value)
    {
        return !is_null($value) ? json_decode($value, true) : [];
    }

    public function _detteReglements()
    {
        return $this->hasMany(DetteReglement::class, 'client', 'id');
    }
    
    public function _deletedVentes()
    {
        return $this->hasMany(DeletedVente::class, 'ctl_payeur');
    }

    public function reglements(): HasMany
    {
        return $this->hasMany(Reglement::class, 'client_id');
    }

    // LES CLIENTS AJOUTE PAR FORCE A BEF
    public function  Added_To_Bef()
    {
        return in_array($this->id,[371,298,2634]);
    }

    public function  Is_Bef()
    {
        return $this->commandeclients()->count() == 0 && $this->debit_old && !in_array($this->id,[959,1624,1971,1721,2079,2028,2141,2334,2115,1940,483,
        1949,1949,1767,1684,1458,1417,576,572,1435,1669,728,2295,446,1080,895,7,1630,2249,2328,178,2926,2237,2630,2896,999,2634]);
    }

    public function  Is_Inactif()
    {
        return $this->commandeclients()->count() == 0 && !$this->debit_old && $this->created_at < "2024-12-31" && !in_array($this->id, [1518,1435,1669,728,890,2482,1559,2150,643,
        1409,958,1317,1545,969,446,1080,2125,2242,103,1956,53,1343,2338,39,2017,1924,1122,2319,5,304,763,1663,702,1603,239,2263,389,197,2367,2317,999,2376,2220,1895,1298]);
    }
}
