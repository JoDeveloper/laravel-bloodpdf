<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2134 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l3 = (int)(($l0 === 0));
if (($l3)) { goto B2; }
F2564::run($l2);
B2:
F2563::run($l2);
$l4 = (F2562::run($l1, 16));
if ((($l4 === 0))) { goto B9; }
$t3 = namespace\__loadI64(0 + 1297512);
namespace\__storeI64(0 + 1297512, (\is_int($v64 = $t3 + $l1) ? $v64 : namespace\__add64($t3, $l1)));
if (($l3)) { goto B16; }
$l3 = ($l1 & 0xFFFFFFFF);
if ((($l3 === 0))) { goto B16; }
namespace\__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), ($l0 & 0xFFFFFFFF), $l3);
B16:
$s0 = $l4;
return $s0;
B9:
F24::run(7, $l2);
namespace\__trap();
}
}
