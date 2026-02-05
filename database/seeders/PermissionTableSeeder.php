<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;

class PermissionTableSeeder extends Seeder
{
    
  public function run(): void{
    $permissions = ['role-list','role-create','role-edit','role-delete',
          'categorie-list','categorie-create','categorie-edit','categorie-delete','produit-list','produit-create','produit-edit','produit-delete','attribut-list','attribut-create','attribut-edit','attribut-delete',
          'user-list','user-create','user-edit','user-delete','commande-list','commande-create','commande-confirmerCommande','commande-delete'];
      foreach ($permissions as $permission) {Permission::create(['name' => $permission]);}}
}