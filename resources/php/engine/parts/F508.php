<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F508 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI64($l1 + 8);
__storeI328($l0 + 496, (int)(($t0 !== 0)));
$l0 = ($l0 + 192) & 0xFFFFFFFF;
F477::run($l0);
__copy($__bloodpdfEngineM, $l0, $l1, 48);
}
}
