<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2536 {
public static function run($l0, $l1) {
$t0 = namespace\__loadI64($l0 + 392);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B1; }
$l1 = (namespace\__loadI32((((namespace\__loadI32($l0 + 384)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B1; }
$s0 = $l1;
return $s0;
B1:
return (F100::run(($l0 + 280) & 0xFFFFFFFF));
}
}
