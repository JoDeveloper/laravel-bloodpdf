<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1414 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = F1551::run($l1);
$t1 = F1049::run($t0 * (255.0));
$l5 = $t1;
$t2 = F1551::run($l2);
$t3 = F1049::run($t2 * (255.0));
$l6 = $t3;
$t4 = F1551::run($l3);
$t5 = F1049::run($t4 * (255.0));
$l7 = $t5;
$t6 = F1049::run($l4 * (255.0));
__storeI328($l0 + 3, $t6);
__storeI328($l0 + 2, $l7);
__storeI328($l0 + 1, $l6);
__storeI328($l0, $l5);
}
}
