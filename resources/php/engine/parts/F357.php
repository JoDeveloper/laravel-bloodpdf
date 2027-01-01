<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F357 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F249::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0, 1244976, 0, 0);
if (($addr = $l2 + 276) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
F371::run($l0, $t0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 576) & 0xFFFFFFFF;
}
}
