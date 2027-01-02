<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F529 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1.0;
$t0 = F189::run(1.0, $l1);
$l0 = namespace\__fdiv($l0, $t0);
if ((($l0 <= (0.0)))) { goto B10; }
$l4 = \unpack('q', \pack('e', $l0))[1];
if ((namespace\__ltu64(-9218868437227405312, (namespace\__add64($l4, -9218868437227405312))))) { goto B16; }
$t3 = (($l4 > -1)) ? $l0 : (NAN);
$l4 = $l4 & 9223372036854775807;
$l3 = (namespace\__ltu64(9218868437227405312, $l4)) ? $l0 : ((($l4 === 0)) ? (-INF) : $t3);
goto B15;
B16:
F531::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadF64($l2 + 8));
$l1 = $l3 * (0.30102999566361177);
$l5 = (namespace\__loadF64($l2 + 16));
$l6 = $l5 * (0.4342944818781689);
$l7 = $l1 + $l6;
$l8 = (namespace\__loadF64($l2 + 24));
$l3 = $l7 + ((($l8 * (0.4342944818781689)) + (($l3 * (3.694239077158931E-13)) + (($l8 + $l5) * (2.5082946711645275E-11)))) + ($l6 + ($l1 - $l7)));
B15:
$l3 = (F532::run(10.0, \floor($l3)));
$l0 = namespace\__fdiv($l0, $l3);
if ((($l0 <= (1.0)))) { goto B10; }
if (((((int)(($l0 <= (2.0)))) === 0))) { goto B42; }
$l3 = $l3 + $l3;
goto B10;
B42:
if (((((int)(($l0 <= (2.5)))) === 0))) { goto B48; }
$l3 = $l3 * (2.5);
goto B10;
B48:
$l3 = $l3 * ((($l0 <= (5.0))) ? (5.0) : (10.0));
B10:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
