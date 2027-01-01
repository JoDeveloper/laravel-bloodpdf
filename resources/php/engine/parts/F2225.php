<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2225 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1; }
namespace\f98($l1, 1094824, 3);
namespace\__storeI328($l0 + 54, 1);
B1:
if (($addr = $l0 + 53) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B10; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l2))) { goto B10; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) == $l3))) { goto B9; }
B10:
namespace\f98($l1, 1061517, 2);
F726::run($l1, $l2);
namespace\f99($l1, 32);
F1456::run($l1, $l3);
namespace\f98($l1, 1094175, 4);
namespace\__storeI32($l0 + 48, $l2);
namespace\__storeI328($l0 + 53, 1);
namespace\__storeF64($l0 + 24, $l3);
B9:
}
}
