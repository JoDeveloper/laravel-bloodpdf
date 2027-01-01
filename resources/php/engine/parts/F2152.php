<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2152 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F20::run($l1, $l0, 0, 10, 0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return (($l0 === 4611686018427387904)) ? 2 : (__add64($l3, (((int)(__ltu64(9223372036854775801, $l2))))));
}
}
