<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2758 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($l1 * (1.4426950408889634)) + (105553116266496.0);
__storeF64($l0 + 8, $l2);
$l3 = (((((\unpack('q', \pack('e', $l2))[1]) & 0xFFFFFFFF)) & 63) << (3 & 31)) & 0xFFFFFFFF;
$t0 = __loadF64((($l3 + 1291856) & 0xFFFFFFFF));
$l4 = $t0;
$l2 = $l2 + (-105553116266496.0);
$l1 = ($l1 + ($l2 * (-0.693147175014019))) + ($l2 * (-5.5459262969660605E-9));
$l2 = $l1 * $l1;
$t1 = __loadF64((($l3 + 1289296) & 0xFFFFFFFF));
__storeF64($l0, $l4 + (($l4 * ($l1 + ($l2 * ((($l1 * (0.1666666666665788)) + (0.4999999999994855)) + ($l2 * (($l1 * (0.008333341995151095)) + (0.0416667233731982))))))) + $t1));
}
}
