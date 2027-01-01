<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1342 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1343::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
if ((($l1 < 14))) { goto B8; }
$t1 = namespace\__loadI64($l0 + 32);
if ((!namespace\__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1))) { goto B8; }
$l1 = (namespace\__loadI3216U($l3 + 20));
$l4 = ($l1) ? ((float)$l1) : (1000.0);
$l5 = $l2;
if ((($l2 <= (0.0)))) { goto B18; }
$l5 = (namespace\__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B18:
$l5 = $l5 * (1.3333333333333333);
$t5 = namespace\__loadI3216S($l3 + 22);
$t6 = F1344::run($l5, (float)($t5 >= 0x80000000 ? $t5 - 0x100000000 : $t5), $l4);
$t7 = namespace\__loadI3216S($l3 + 24);
$t8 = F1344::run($l5, -((float)($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7)), $l4);
$t9 = namespace\__loadI3216S($l3 + 26);
$t10 = F1344::run($l5, (float)($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9), $l4);
$l4 = (($t6 + $t8) + $t10) * (0.75);
$l4 = (($l4 > (0.0))) ? $l4 : ($l2 * (1.2));
goto B7;
B8:
$t11 = namespace\__loadI3216S($l3 + 22);
$t12 = namespace\__loadI3216S($l3 + 24);
$t13 = namespace\__loadI3216S($l3 + 26);
$l4 = $l2 * (namespace\__fdiv(((((float)($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11)) - ((float)($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12))) + ((float)($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13))), (1000.0)));
$l2 = $l2 * (1.2);
if ((($l4 > $l2))) { goto B7; }
if ((($l2 != $l2))) { goto B7; }
if ((($l4 == $l2))) { goto B43; }
$l4 = $l2;
goto B7;
B43:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B7:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
