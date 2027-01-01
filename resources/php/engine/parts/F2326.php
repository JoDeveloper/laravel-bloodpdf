<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2326 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!namespace\__ltu64(($l2 & 65535), $t0))) { goto B5; }
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 & 65535) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
B5:
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l4);
}
}
