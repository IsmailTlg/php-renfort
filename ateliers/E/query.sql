-- query de join 
select l.client, v.modele from locations as l
inner join velos as v on l.velo_id = v.id;