<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1034 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l4 = 0.0;
$l5 = (namespace\__loadF64($l0 + 2928));
if ((($l5 <= (0.001)))) { goto B3; }
if ((((namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF))) === 0))) { goto B8; }
$t4 = namespace\__loadF64($l2);
$t5 = namespace\__loadF64($l2 + 16);
$t6 = namespace\__loadF64($l3);
$t7 = namespace\__loadF64($l3 + 16);
$l4 = (($t4 + $t5) + $t6) + $t7;
if ((($l1 > $l4))) { goto B12; }
if ((($l4 != $l4))) { goto B12; }
if ((($l1 == $l4))) { goto B22; }
$l1 = $l4;
goto B12;
B22:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B12:
$t11 = namespace\__loadF64($l2 + 8);
$t12 = namespace\__loadF64($l2 + 24);
$t13 = namespace\__loadF64($l3 + 8);
$t14 = namespace\__loadF64($l3 + 24);
$s0 = (F509::run(1, $l5 * $l1, $t11, $t12, $t13, $t14));
return $s0;
B8:
$l4 = 0.0;
if (((((int)(($l1 >= (0.0)))) === 0))) { goto B39; }
$l4 = $l1;
if ((($l1 != (0.0)))) { goto B39; }
$l4 = 0.0;
B39:
$l4 = $l5 * $l4;
B3:
return $l4;
}
}
