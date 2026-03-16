<?php

namespace App\Services;

use Adldap\Laravel\Facades\Adldap;
use Illuminate\Support\Str;

class LdapService
{
    public function authenticate($username, $password)
    {

        return Adldap::auth()->attempt($username, $password);
    }

    public function search($email)
    {

        $baseRadiologia = 'OU=Radiologia,OU=Usuarios,OU=Hospital Daher Lago Sul (PRD),DC=hdls,DC=home';
        $baseTI = 'OU=TI,OU=Usuarios,OU=Hospital Daher Lago Sul (PRD),DC=hdls,DC=home';

        $usersRadiologia =  Adldap::search()->users()->in($baseRadiologia)->get();
        $usersTI =  Adldap::search()->users()->in($baseTI)->get();

        $users = $usersRadiologia->merge($usersTI);

        // dd($users);

        if ($users->count() > 0) {
            // Iterar sobre os resultados da pesquisa
            foreach ($users as $user) {
                // Acessar os atributos do usuário
                $name = $user->getCommonName();
                $principal = $user->getUserPrincipalName();

                if(Str::lower($email) == Str::lower($principal)){
                    return $user;
                }
            }
        } else {
            return false;
        }



    }
}
