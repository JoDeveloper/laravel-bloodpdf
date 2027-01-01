<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2066 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
F99::run($l0, 48);
return;
} while (false);
do {
$l2 = __divs64($l1, 10);
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1));
$t1 = (((\is_int($v64 = $l2 * -10) ? $v64 : __mul64($l2, -10))) !== $l3);
if ($t1) { break 1; }
F1630::run($l0, $l2);
return;
} while (false);
do {
do {
do {
$t2 = ($l1 > -1);
if ($t2) { break 1; }
$t3 = ($l1 !== (PHP_INT_MIN));
if ($t3) { break 2; }
F45::run(1836400111, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __divu64($l1, 10000);
$l1 = __add64(((\is_int($v64 = $l2 * 4294957296) ? $v64 : __mul64($l2, 4294957296))), $l1);
break 2;
} while (false);
F99::run($l0, 45);
$l2 = __divu64($l3, 10000);
$l1 = __sub64(((\is_int($v64 = $l2 * 4294957296) ? $v64 : __mul64($l2, 4294957296))), $l1);
} while (false);
F726::run($l0, $l2);
F99::run($l0, 46);
$l4 = ($l1 & 0xFFFFFFFF);
$l5 = __divu($l4, 10);
F716::run($l0, ((((((__remu((__divu($l4, 100)), 10)) << (8 & 31)) & 0xFFFFFFFF) | (__divu($l4, 1000))) | (((__remu($l5, 10)) << (16 & 31)) & 0xFFFFFFFF)) | (((((__mul32($l5, 4294967286)) + $l4) & 0xFFFFFFFF) << (24 & 31)) & 0xFFFFFFFF)) | 808464432);
}
}
