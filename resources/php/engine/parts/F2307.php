<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2307 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((($l3 === 0))) { goto B8; }
$l7 = (F341::run($l0, $l1, $l4, $l5));
F342::run(($l6 + 920) & 0xFFFFFFFF, $l0, $l1);
$l8 = (namespace\__loadI32($l6 + 920));
$l9 = (namespace\__loadI64($l6 + 928));
if ((($l7 != (12.0)))) { goto B19; }
$l1 = 0;
if ((($l9 === 0))) { goto B18; }
B19:
$l0 = (($l9 === 0)) ? 1299392 : $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B29; }
$l1 = $l9;
goto B18;
B29:
$l1 = (namespace\__loadI64((($l2 + 752) & 0xFFFFFFFF)));
$t8 = namespace\__loadI64((($l2 + 744) & 0xFFFFFFFF));
if (((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t8) === 0))) { goto B35; }
F343::run($l6, ($l2 + 712) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, $l0, $l9, $l7, $l4, $l5);
F344::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, $l6, 920);
B35:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
continue 1;
}
B18:
$t10 = namespace\__loadI64($l6 + 936);
namespace\f325($l8, $l1, $t10);
B8:
$__bloodpdfEngineG0 = ($l6 + 944) & 0xFFFFFFFF;
}
}
