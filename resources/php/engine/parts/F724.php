<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F724 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$l4 = ($l2 + 16) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l0 + 152));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B24; }
$l1 = 4294967295;
goto B21;
B24:
F726::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, 1235304);
if ((((namespace\__loadI328U($l2 + 8)) === 0))) { goto B31; }
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l2 + 56, $l8);
$l9 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l2 + 48, $l9);
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l4)));
$l10 = (int)(($l8 < -6917529027641081856));
$l9 = ($l10) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l11 = (int)(($l9 === $l5));
if ((($l9 !== $l5))) { goto B46; }
if ((($l5 === 0))) { goto B46; }
$t12 = namespace\__loadI32($l2 + 40);
$l11 = (int)(((namespace\f21(($l10) ? (($l2 + 40) & 0xFFFFFFFF) : $t12, $l7, $l6)) === 0));
B46:
if ((($l8 < 1))) { goto B55; }
namespace\f64($l4);
B55:
if (($l11)) { goto B21; }
B31:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B21:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l1;
}
}
