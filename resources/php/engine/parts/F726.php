<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F726 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = !(($l1 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = F74::run($l0, 1, 583808601);
__storeI328($t1, (($l1 & 0xFFFFFFFF)) | 48);
return;
} while (false);
do {
$t2 = ((99 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = __loadI3216U((((((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1276688) & 0xFFFFFFFF));
F718::run($l0, $t3);
return;
} while (false);
F2723::run($l0, $l1, 0);
}
}
