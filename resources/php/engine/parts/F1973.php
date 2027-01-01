<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1973 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
if ((($l1 > $l2))) { goto B0; }
if ((($l2 != $l2))) { goto B0; }
if ((($l1 == $l2))) { goto B5; }
$l1 = $l2;
goto B0;
B5:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B0:
$l2 = $l4 - $l1;
$l1 = $l0 + ($l5 * (0.5));
if ((($l1 > $l3))) { goto B14; }
if ((($l3 != $l3))) { goto B14; }
if ((($l1 == $l3))) { goto B20; }
$l1 = $l3;
goto B14;
B20:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B14:
if ((($l2 < $l1))) { goto B28; }
if ((($l1 != $l1))) { goto B28; }
if ((($l2 == $l1))) { goto B33; }
$l2 = $l1;
goto B28;
B33:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B28:
if ((($l0 > $l2))) { goto B41; }
if ((($l2 != $l2))) { goto B41; }
if ((($l0 == $l2))) { goto B46; }
$s0 = $l2;
return $s0;
B46:
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l0))[1]))))[1];
B41:
return $l0;
}
}
