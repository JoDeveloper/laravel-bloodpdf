<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F534 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0 + 80);
$t1 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$t2 = F535::run($l0, $t0, $t1, $l1);
return (int)(($t2 !== -1));
}
}
