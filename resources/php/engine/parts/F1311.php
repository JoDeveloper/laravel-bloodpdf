<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1311 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = namespace\__loadI32($l0);
$l2 = (namespace\__loadI64($l0 + 16));
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? $l0 : $t0;
$t2 = namespace\__loadI64($l0 + 8);
$l5 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t2;
$l2 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B15; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = (namespace\__loadI328U($l4));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if ((($l3 < 204))) { continue 1; }
break;
}
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
F113::run($l1, $l0, $l2);
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = 1;
$l4 = (namespace\__loadI32($l1));
if (((F1949::run($l4)) & 1)) { goto B14; }
$l6 = (F75::run($l4));
if (((($l4 & 4294967168) === 2304))) { goto B14; }
if (($l6 & 1)) { goto B14; }
if ((((($l4 + 4294959062) & 0xFFFFFFFF) < 5))) { goto B14; }
if ((((($l4 + 4294959002) & 0xFFFFFFFF) < 4))) { goto B14; }
if ((($l4 !== 3635))) { continue 1; }
goto B14;
}
B15:
$l3 = 0;
B14:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
}
}
