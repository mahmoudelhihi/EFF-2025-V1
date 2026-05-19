# Database Struture:
## Relations OneToMany
2 - Velo
(id, matricule, #id_batterie, date_derniere_maintenance, date_prochaine_maintenance)
1- Batterie
(id,numero_serie, capacite, sante_batterie, nombre_cycles, statut)
4- Changement
(id, #id_velo, #id_ancienne_batterie, #id_nouvelle_batterie, date_changement, #id_technicien,raison)
3- Technicien
(id, nom, telephone, email, specialite)