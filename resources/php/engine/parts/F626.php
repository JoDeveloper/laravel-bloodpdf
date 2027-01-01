<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F626 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l3 = 0;
$l4 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l1 !== $l3);
if ($t1) { break 1; }
$l2 = 1;
break 3;
} while (false);
do {
$t2 = __loadI64($l0 + 40);
$t3 = !__ltu64($l3, $t2);
if ($t3) { break 1; }
$l3 = __add64($l3, 1);
$t4 = __loadI32($l0 + 32);
$l5 = ($t4 + $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t5 = __loadI328U($l5);
$t6 = ($t5 === 3);
if ($t6) { continue 2; }
break 3;
} while (false);
break;
}
F48::run(912098310, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
}
}
