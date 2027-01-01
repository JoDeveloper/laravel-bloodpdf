<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F746 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadF64($l0);
$t1 = __loadI328U((($l0 + 12) & 0xFFFFFFFF));
$t2 = F752::run($t0, $t1);
$t3 = __loadF64($l0 + 80);
$t4 = __loadF64($l0 + 112);
$t5 = __loadF64($l0 + 128);
$t6 = __loadF64($l0 + 32);
$t7 = __loadI328U((($l0 + 44) & 0xFFFFFFFF));
$t8 = F752::run($t6, $t7);
$t9 = __loadF64($l0 + 96);
return (((($t2 + $t3) + $t4) + $t5) + $t8) + $t9;
}
}
