<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F571 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$l1 = $l1 & 255;
$t0 = ($l1 > 6);
if ($t0) { break 1; }
$t1 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 122) === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 6038);
$t3 = $t2;
if ($t3) { break 1; }
F420::run($l0);
__storeI328($l0 + 6039, 1);
} while (false);
}
}
