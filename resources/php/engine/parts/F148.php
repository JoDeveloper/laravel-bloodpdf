<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F148 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = F934::run(($l1 + 1560) & 0xFFFFFFFF, $l2);
$l3 = $t0;
$t1 = F934::run(($l1 + 1584) & 0xFFFFFFFF, $l2);
$l4 = $t1;
$t2 = F934::run(($l1 + 1608) & 0xFFFFFFFF, $l2);
$l5 = $t2;
$t3 = F934::run(($l1 + 1632) & 0xFFFFFFFF, $l2);
$l2 = $t3;
$t4 = F811::run((($l5 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5) : (0.0));
$l5 = $t4;
$t5 = F811::run((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
$l4 = $t5;
$t6 = F811::run((($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
$l3 = $t6;
$t7 = F811::run((($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
__storeF64($l0 + 24, $t7);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
}
}
