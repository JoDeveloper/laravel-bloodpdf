<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F70 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$l2 = 14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = !__ltu64(((\is_int($v64 = $l2 + -14) ? $v64 : __add64($l2, -14))), $l1);
if ($t1) { break 2; }
$t2 = ($l2 === 4294967295);
if ($t2) { break 3; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
$s0 = ($l2 & 0xFFFFFFFF);
return $s0;
} while (false);
F45::run(671023643, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
