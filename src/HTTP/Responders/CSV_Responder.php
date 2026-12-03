<?php

namespace JF\HTTP\Responders;

use JF\HTTP\Responder;
use JF\FileSystem\Dir;

/**
 * Classe que formata e envia resposta das requisições ao cliente.
 */
class CSV_Responder extends Responder
{
    /**
     * Armazena os header do tipo de resposta.
     */
    protected static $headers = [ 'text/csv' ];

    /**
     * Instancia a classe da rota, executa e envia a resposta ao cliente.
     */
    public static function send( $data, $controller_obj )
    {
        // Desliga todos os buffers de saída ativos
        while ( ob_get_level() > 0 ) {
            @ob_end_clean();
        }

        // Impede o uso do buffering
        ini_set('output_buffering', 'Off');
        ini_set('implicit_flush', 1);
        ob_implicit_flush(1);

        $parts          = explode( '\\', get_class( $controller_obj ) );
        array_pop( $parts );
        $control_name   = array_pop( $parts );
        // self::setHeader( 'csv', $controller_obj->charset() );
        $filename       = isset( $controller_obj->filename )
            ? $controller_obj->filename . '.csv'
            : $control_name . '.csv';
        $data           = json_decode( json_encode( $data ), true );
        $data           = gettype( current( $data ) ) !== 'array'
            ? array( $data )
            : $data;
        $labels         = array_keys( current( $data ) );
        $map            = $controller_obj->csvMap();

        foreach ( $map as $old_label => $new_label )
        {
            unset( $map );

            $pos_label  = array_search( $old_label, $labels );
            
            if ( $pos_label !== false )
                $labels[ $pos_label ] = $new_label;
        }
        
        header( "Content-Disposition: attachment; filename=$filename" );

        $file           = fopen( 'php://output', 'w' );
        fputs( $file, "\xEF\xBB\xBF" ); // UTF-8 BOM
        
        $separator      = $controller_obj->separator();
        $enclosure      = $controller_obj->enclosure();
        fputcsv( $file, $labels, $separator, $enclosure, '\\' );

        foreach ( $data as $row )
        {
            fputcsv( $file, $row, $separator, $enclosure, '\\' );
            flush(); // força envio da linha
        }
        
        fclose( $file );
        exit();
    }

    /**
     * Configura o header da resposta de acordo com o formato do arquivo.
     */
    public static function setHeader( $type = null, $charset = null )
    {
        parent::setHeader( 'csv', $charset );
    }
}
