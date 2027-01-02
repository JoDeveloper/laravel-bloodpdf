<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2732 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2733::run($l3, $l1);
$l4 = 0;
$l5 = (namespace\__loadI64($l3 + 8));
$l1 = (namespace\__loadI64($l3));
if ((($l2 === 16))) { goto B12; }
$l2 = $l2 << (3 & 63);
$l4 = (\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2));
$l1 = (namespace\__shru64($l1, $l4)) | ($l5 << ($l2 & 63));
$l4 = $l4 & 56;
B12:
namespace\__storeI64($l0, $l1);
namespace\__storeI64($l0 + 8, namespace\__shru64($l5, $l4));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
