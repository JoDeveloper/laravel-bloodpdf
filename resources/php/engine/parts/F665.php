<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F665 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = !__ltu64($l1, 10);
if ($t0) { break 1; }
$t1 = F74::run($l0, 1, 583808601);
__storeI328($t1, (($l1 & 0xFFFFFFFF)) | 48);
return;
} while (false);
do {
$t2 = __ltu64(99, $l1);
if ($t2) { break 1; }
$t3 = __loadI3216U((((((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1276368) & 0xFFFFFFFF));
F657::run($l0, $t3);
return;
} while (false);
F2717::run($l0, $l1, 0);
}
}
