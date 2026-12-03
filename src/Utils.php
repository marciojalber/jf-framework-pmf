<?php

namespace JF;

/**
 * Classe principal do framework
 */
class Utils
{
    /**
     * Método para exportar uma variável.
     */
    public static function getMac()
    {
        return WIN
            ? self::getMacWindows()
            : self::getMacUnix();
    }

    /**
     * Define a pasta de produtos da aplicação.
     */
    public static function getMacWindows()
    {
        $info   = shell_exec( 'ipconfig /all' );
        preg_match( '/Endere.o F.sico.*: (.*)/', $info, $matches );
        $mac    = $matches[ 1 ];
        $mac    = strtolower( str_replace( '-', ':', $mac ) );

        return $mac;
    }

    /**
     * Define a pasta de produtos da aplicação.
     */
    public static function getMacUnix()
    {
        $info   = shell_exec( 'netstat -ie | egrep "..:..:..:..:..:.."' );
        $mac    = $info
            ? substr( $info, -17 )
            : null;

        return $mac;
    }

    /**
     * Método para exportar uma variável.
     */
    public static function var_export( $var = null, $to_php_file = false )
    {
        $var        = var_export( $var, true );
        $response   = preg_replace( '/array \(/', 'array(', $var ?? '' );
        $response   = preg_replace( '/=> [\r\n] +array\(/', '=> array(', $response ?? '' );
        $response   = $to_php_file
            ? '<?php' . N . N . 'return ' . $response . ';' . N
            : $response;

        return $response;
    }

    /**
     * Método para exportar uma variável.
     */
    public static function varExport( $var, $to_php_file = false )
    {
        $export = var_export( $var, 1 );
        $export = preg_replace("/^([ ]*)(.*)/m", '$1$1$2', $export ?? '');
        $array  = preg_split("/\r\n|\n|\r/", $export ?? '' );
        $array  = preg_replace(["/\s*array\s\($/", "/\)(,)?$/", "/\s=>\s$/"], [NULL, ']$1', ' => ['], $array ?? '');
        $export = join(PHP_EOL, array_filter(["["] + $array));
        $export = $to_php_file
            ? '<?php' . N . N . 'return ' . $export . ';' . N
            : $export;

        return $export;
    }

    public static function iniExport(array $data): string
    {
        $ini_value = function(mixed $value): string
        {
            if (is_bool($value)) {
                return $value ? 'true' : 'false';
            }

            if (is_numeric($value)) {
                return (string) $value;
            }

            return '"' . addcslashes((string) $value, "\\\"\n\r") . '"';
        };

        $ini = '';

        foreach ($data as $key => $value)
        {
            if (!is_array($value))
            {
                $ini .= "$key = " . $ini_value($value) . "\n";
                continue;
            }

            $ini .= "\n[$key]\n";

            foreach ($value as $k1 => $v1)
            {
                if (!is_array($v1))
                {
                    $v1 = $ini_value($v1);
                    $ini .= "$k1 = $v1\n";
                    continue;
                }

                foreach ($v1 as $k2 => $v2)
                {
                    $k2 = $ini_value($k2);
                    $v2 = $ini_value($v2);
                    $ini .= $k1 . "[$k2] = $v2\n";
                }
            }
        }

        return $ini;
    }

    /**
     * Remove os caracteres especiais de um texto.
     */
    public static function createDateRange( $active_date, $end, $function = null )
    {
        $dates      = [];
        $date_obj   = new \DateTime( $active_date );

        while ( $active_date <= $end )
        {
            $dates[]        = $function
                ? $function( $date_obj )
                : $active_date;
            $date_obj->add( new \DateInterval( 'P1D' ) );
            $active_date    = $date_obj->format( 'Y-m-d' );
        }

        return $dates;
    }

    /**
     * Converte um array em um json.
     */
    public static function isAssoc(array $arr): bool
    {
        $i = 0;
        
        foreach ($arr as $k => $_) {
            if ($k !== $i++) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Converte um array em um json.
     */
    public static function arrayToJson($arr)
    {
        // Better then json_decode( json_encode($arr) )

        if ( !is_array($arr) )
            return $arr;

        if (self::isAssoc($arr)) {
            $obj = new \stdClass();
            
            foreach ($arr as $k => $v)
                $obj->$k = self::arrayToJson($v);

            return $obj;
        }

        foreach ($arr as $k => $v)
            $arr[$k] = self::arrayToJson($v);

        return $arr;
    }


    /**
     * Remove os caracteres especiais de um texto.
     */
    public static function simpleText( $text )
    {
        $text   ??= '';
        $text   = preg_replace( '/[ÀÁÂÃÄ]/',    'A',    $text );
        $text   = preg_replace( '/[ÈÉÊË]/',     'E',    $text );
        $text   = preg_replace( '/[ÌÍÎÏ]/',     'I',    $text );
        $text   = preg_replace( '/[ÒÓÔÕÖ]/',    'O',    $text );
        $text   = preg_replace( '/[ÙÚÛÜ]/',     'U',    $text );
        $text   = preg_replace( '/[Ç]/',        'C',    $text );

        $text   = preg_replace( '/[àáâãäº]/',   'a',    $text );
        $text   = preg_replace( '/[èéêë]/',     'e',    $text );
        $text   = preg_replace( '/[ìíîï]/',     'i',    $text );
        $text   = preg_replace( '/[òóôõöº]/',   'o',    $text );
        $text   = preg_replace( '/[ùúûü]/',     'u',    $text );
        $text   = preg_replace( '/[ç]/',        'c',    $text );

        return $text;
    }
}
