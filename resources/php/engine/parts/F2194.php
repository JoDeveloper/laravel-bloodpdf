<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2194 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = namespace\__loadI64($l0 + 88);
F542::run($l1, $l0, $t0);
$l2 = (namespace\__loadI64($l1));
if ((($l2 === 0))) { goto B8; }
$l3 = (namespace\__loadI64($l1 + 8));
F543::run(($l0 + 80) & 0xFFFFFFFF, $l3);
F2195::run(($l0 + 104) & 0xFFFFFFFF, $l3);
F544::run($l0, $l2, $l3);
B8:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
