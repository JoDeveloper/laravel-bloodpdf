<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F143 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l3 !== 4294967295))) { goto B7; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
F535::run(($l2 + 8) & 0xFFFFFFFF);
$t3 = namespace\f69($l1, 696, 2699387437);
namespace\__copy($__bloodpdfEngineM, $t3, ($l2 + 8) & 0xFFFFFFFF, 696);
namespace\__storeI6432($l0 + 92, $l4);
$l4 = $l4 & 4294967295;
goto B6;
B7:
$l4 = $l3;
B6:
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
return $l4;
}
}
