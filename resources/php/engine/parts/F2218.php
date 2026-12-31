<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2218 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$t0 = F2205::run($l2, $l3);
$l4 = $t0;
$l5 = $l1 << (62 & 63);
$t1 = F2204::run($l2, $l3);
$l6 = \unpack('q', \pack('e', $t1))[1];
$t2 = __sub64(0, ($l1 & 1));
$l1 = \unpack('q', \pack('e', $l4))[1];
$t3 = ((__add64($l5, 4611686018427387904)) & (PHP_INT_MIN)) ^ $l6;
$l6 = $t2 & ($l6 ^ $l1);
__storeI64($l0 + 8, $t3 ^ $l6);
__storeI64($l0, (($l5 & (PHP_INT_MIN)) ^ $l1) ^ $l6);
}
}
