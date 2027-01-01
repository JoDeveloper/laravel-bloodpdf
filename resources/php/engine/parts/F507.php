<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F507 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = F252::run(($l1 + 1592) & 0xFFFFFFFF, $l2);
$t1 = F1107::run($t0);
$l3 = $t1;
$t2 = F252::run(($l1 + 1616) & 0xFFFFFFFF, $l2);
$t3 = F1107::run($t2);
$l4 = $t3;
$t4 = F252::run(($l1 + 1640) & 0xFFFFFFFF, $l2);
$t5 = F1107::run($t4);
$l5 = $t5;
$t6 = F252::run(($l1 + 1664) & 0xFFFFFFFF, $l2);
$t7 = F1107::run($t6);
__storeF64($l0 + 24, $t7);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
}
}
