<?php

namespace app\models;

use yii\base\NotSupportedException;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use Yii;

/**
 * Ceci est la classe de modèle Active Record pour la table "fredouil.internaute".
 *
 * @property int $id
 * @property string $pseudo
 * @property string $pass         // Mot de passe
 * @property string $nom
 * @property string $prenom
 * @property string $mail
 * @property string $photo
 * @property string $permis       // Numéro de permis
 *
 * @property Reservation[] $reservations
 * @property Voyage[] $voyagesProposes
 */
class Internaute extends ActiveRecord implements IdentityInterface
{
    // Propriété temporaire pour IdentityInterface (ne doit pas être en BD)
    //public $authKey = 'test-auth-key'; 

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
             [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'required'],
            [['mail'], 'email'],
            [['pseudo'], 'unique', 'message' => 'Ce pseudo est déjà utilisé.'],
            [['mail'], 'unique', 'message' => 'Cet email est déjà utilisé.'],
            [['nom', 'prenom', 'pseudo', 'mail', 'pass', 'permis', 'photo'], 'string', 'max' => 255],
            
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pseudo' => 'Pseudo',
            'pass' => 'Mot de passe',
            
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'mail' => 'Email',
            'permis' => 'Permis',
            'photo' => 'Photo de profil',
        ];
    }
    // Avant sauvegarde : hash du mot de passe en SHA1
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Toujours hacher en SHA1 (nouvel utilisateur )
            
            
            
            // Solution : vérifier si c'est un nouveau mot de passe ou une mise à jour
            if ($insert) {
                // Nouvel utilisateur : hacher le mot de passe
                $this->pass = sha1($this->pass);
            } else {
                // Mise à jour : vérifier si le mot de passe a changé
                $oldUser = self::findOne($this->id);
                if ($oldUser && $this->pass !== $oldUser->pass) {
                    // Le mot de passe a changé, le hacher
                    $this->pass = sha1($this->pass);
                }
            }
             return true;
        }
        return false;
    }
    
    // --- Relations ---

    public function getReservations() // Internaute (1) effectue (0..*) Reservation
    {
        // Reservation.voyageur -> Internaute.id
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    public function getVoyagesProposes() // Internaute (1) propose (0..*) Voyage
    {
        // Voyage.conducteur -> Internaute.id
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    // --- Méthodes Métier ---
    
    /**
     * Méthode du diagramme : estConducteur(): bool
     */
    public function estConducteur(): bool
    {
        return !empty($this->permis);
    }
    
    /**
     * Méthode du diagramme : getUserByIdentifiant(pseudo):Internaute
     */
    public static function getUserByIdentifiant(string $pseudo): ?Internaute
    {
        return static::findOne(['pseudo' => $pseudo]);
    }

    // --- Implémentation IdentityInterface ---

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        // Non implémenté : Retourne null ou lance une exception si l'accès par token n'est pas supporté
        return null;
        // Ou : throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }
    
    
    public static function findByUsername(string $pseudo): ?Internaute
    {
        return static::findOne(['pseudo' => $pseudo]);
    }
    
    public function getId()
    {
        return $this->id;
    }
    
    /**
     * Retourne la clé d'authentification (pour "Se souvenir de moi").
     * Si pas de colonne dédiée dans la BDD, retourne une chaîne vide.
     */
    public function getAuthKey()
    {
        // Retourne une chaîne vide si vous ne stockez pas de clé d'authentification
        return ''; 
    }

    public function validateAuthKey($authKey)
    {
        // Valide toujours si nous ne stockons pas de clé
        return true; 
    }

    /**
     * Valide le mot de passe fourni par l'utilisateur (colonne 'pass').
     * Le mot de passe stocké est SHA1.
     * @param string $password Le mot de passe non-hashé.
     * @return bool
     */
    public function validatePassword($password)
    {
         // Vérifier si le mot de passe stocké est en SHA1 (40 caractères hexadécimaux)
        if (strlen($this->pass) === 40 && ctype_xdigit($this->pass)) {
            // Comparer les hash SHA1
            return strtolower($this->pass) === strtolower(sha1($password));
        }

        // 2. Comparer ce hash avec la valeur stockée dans la colonne 'pass'
        return $this->pass === $password;
    }
}