<?php

namespace App\Constanst;

class Client
{
    const BASE_QUERY = "SELECT 
            RTRIM(c.codigo) AS codigo,
            c.zona,
            RTRIM(c.nombre) AS nombre,
            RTRIM(c.nit_cli) AS nit_cli,
            RTRIM(c.direcc) AS direcc,
            RTRIM(c.barrio) AS barrio,
            c.depto  + c.municipio AS municipio_codigo,
            c.pais,
            c.fechareg,
            c.f_nacio,
            c.activo,
            c.ecivil,
            c.tip_usuario,
            c.contrib,
            c.ocupacion,
            c.creado,
            RTRIM(c.codent) AS cod_entidad,
            RTRIM(c.codent2) AS cod_convenio,
            RTRIM(c.sexo) AS sexo,
            c.pn,
            c.sn,
            c.pa,
            c.sa,
            c.foto,
            c.email,
            c.tip_iden,
            c.usucrea,
            c.usumodi,
            c.sabefirmar,
            c.telacompañante AS telacompanante,
            c.parentresponsable,
            c.cedulaacompañante,
            c.G_poblacional,
            c.P_etnica,
            c.rh,
            RTRIM(c.cel) AS cel,
            c.tel_acompa,
            c.lugarnac,
            c.niv_academi,
            c.n_hijos,
            c2.tip_discapacidad,
            c2.grupo_sisben,
            c2.observaciones_asp,
            c2.pn_responsable,
            c2.sn_responsable,
            c2.pa_responsable,
            c2.sa_responsable,
            c2.patch_documento_asp AS url_document,
            RTRIM(ccb.ciudad) AS municipio,
            p.NOMBRE AS pais_text,
            r.tipodiag AS regimen,
            REPLACE(REPLACE(ocupa.descrip, CHAR(13), ''), CHAR(10), '') AS ocupacion_text,
            RTRIM(eps.nombre) AS entidad,
            RTRIM(ent.clase) AS convenio,
            RTRIM(s.nombre) AS sexo_text,
            RTRIM(doc.documento) AS documento,
            et.etnia,
            gp.grupo,
            dis.discapacidad,
            esco.escolaridad

        FROM cliente c
        INNER JOIN cliente2 c2 ON c2.codigo = c.codigo
        LEFT JOIN CodigosCiudadesdebancos ccb ON ccb.codigociudad = c.cod_ciudad
        LEFT JOIN paises p ON p.CODIGO = c.pais
        LEFT JOIN tipodiag r ON r.codigo = c.contrib
        LEFT JOIN CIUO ocupa ON ocupa.cod = c.ocupacion
        LEFT JOIN cliente eps ON eps.codigo = c.codent
        INNER JOIN entidades ent ON ent.codigo = c.codent2
        LEFT JOIN sexoAsp s ON s.sigla = c.sexo
        LEFT JOIN tipo_doc doc ON doc.tipo = c.tip_iden
        LEFT JOIN etnias_asp et ON et.id = CAST(c.P_etnica AS int)
        LEFT JOIN grupo_poblacional gp ON gp.id = CAST(c.G_poblacional AS int)
        LEFT JOIN tipo_discapacidad dis ON dis.id = CAST(c2.tip_discapacidad AS int)
        LEFT JOIN escolaridad esco ON esco.id = CAST(c.niv_academi AS int)

        WHERE 1=1 {{}}";
}