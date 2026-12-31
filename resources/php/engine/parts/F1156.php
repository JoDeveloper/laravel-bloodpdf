<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1156 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 62);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 291926);
$t0 = F58::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = $t0;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (($l0 < 8)) ? (((__shru64(506097518636040448, ($l0 << (3 & 63)))) & 0xFFFFFFFF)) : $l1;
}
}
