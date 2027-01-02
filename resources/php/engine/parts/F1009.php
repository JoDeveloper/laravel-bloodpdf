<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = ($l4 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l6 = ($l3) ? $l1 : $t2;
$l7 = ($l0 + 232) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l0 + 232));
$l2 = (namespace\__loadI64($l0 + 240));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B17; }
$l8 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l0 = (int)(($l8 < -6917529027641081856));
if ((((($l0) ? (((($l8 >> 56) & 255)) & 31) : $t7) !== $l4))) { goto B23; }
if ((($l4 === 0))) { goto B22; }
$t10 = namespace\__loadI32($l3);
if ((((namespace\f21(($l0) ? $l3 : $t10, $l6, $l5)) === 0))) { goto B22; }
B23:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = ($l3 + 80) & 0xFFFFFFFF;
continue 1;
B22:
break;
}
F1010::run($l3);
goto B16;
B17:
$l3 = (namespace\f69($l7, 80, 3487039337));
B16:
namespace\__copy($__bloodpdfEngineM, $l3, $l1, 80);
}
}
