<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F571 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B1; }
$t2 = namespace\__loadI32((($l0 + 40) & 0xFFFFFFFF));
$t3 = namespace\__loadI64((($l0 + 48) & 0xFFFFFFFF));
$t4 = namespace\__loadI64((($l0 + 56) & 0xFFFFFFFF));
namespace\f473($t2, $t3, $t4);
B1:
}
}
