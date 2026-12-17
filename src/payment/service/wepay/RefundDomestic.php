<?php
// +----------------------------------------------------------------------
// | ThinkPHP Payment [Simple Payment Extension For ThinkPHP]
// +----------------------------------------------------------------------
// | ThinkPHP 支付扩展
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: axguowen <axguowen@qq.com>
// +----------------------------------------------------------------------

namespace think\payment\service\wepay;

use GuzzleHttp\Exception\RequestException;

/**
 * 微信支付国内退款服务
 */
class RefundDomestic extends Base
{
    /**
     * 退款申请
     * @access public
     * @param string $outRefundNo
     * @param string $outTradeNo
     * @param string $refundAmount
     * @param string $totalAmount
     * @return array
     */
    public function apply($outRefundNo, $outTradeNo, $refundAmount, $totalAmount)
    {
        try {
            // 获取响应
            $response = $this->handler->getChainable()
            ->chain('v3/refund/domestic/refunds')
            ->post(['json' => [
                'out_refund_no' => $outRefundNo,
                'out_trade_no' => $outTradeNo,
                'appid' => $this->handler->getConfig('mp_appid'),
                'description' => $subject,
                'notify_url' => $this->handler->getConfig('notify_url'),
                'amount' => [
                    'refund' => $refundAmount,
                    'total' => $totalAmount,
                    'currency' => 'CNY',
                ],
            ]]);
        } catch(\Exception $e){
            // 如果不是请求异常或者没有响应，则抛出异常
            if (!($e instanceof RequestException) || !$e->hasResponse()) {
                // 返回
                return [null, $e];
            }
            // 获取响应
            $response = $e->getResponse();
        }
        // 获取响应数据
        $bodyData = json_decode((string) $response->getBody(), true);
        // 解析失败
        if(!is_array($bodyData)){
            // 返回
            return [null, new \Exception('响应数据解析失败', $response->getStatusCode())];
        }
        // 如果响应状态码不是200
        if ($response->getStatusCode() != 200){
            // 错误信息
            $message = isset($bodyData['code']) ? $bodyData['code'] : '请求接口失败';
            // 如果存在错误信息
            if(isset($bodyData['message'])){
                $message = $bodyData['message'];
            }
            // 返回
            return [null, new \Exception($message, $response->getStatusCode())];
        }
        // 返回
        return [$bodyData, null];
    }

    /**
     * 查询单笔退款（通过商户退款单号）
     * @access public
     * @param string $outRefundNo
     * @return array
     */
    public function detail($outRefundNo)
    {
        try {
            // 获取响应
            $response = $this->handler->getChainable()
            ->chain('v3/refund/domestic/refunds/' . $outRefundNo)
            ->get();
        } catch(\Exception $e){
            // 如果不是请求异常或者没有响应，则抛出异常
            if (!($e instanceof RequestException) || !$e->hasResponse()) {
                // 返回
                return [null, $e];
            }
            // 获取响应
            $response = $e->getResponse();
        }
        // 获取响应数据
        $bodyData = json_decode((string) $response->getBody(), true);
        // 解析失败
        if(!is_array($bodyData)){
            // 返回
            return [null, new \Exception('响应数据解析失败', $response->getStatusCode())];
        }
        // 如果响应状态码不是200
        if ($response->getStatusCode() != 200){
            // 错误信息
            $message = isset($bodyData['code']) ? $bodyData['code'] : '请求接口失败';
            // 如果存在错误信息
            if(isset($bodyData['message'])){
                $message = $bodyData['message'];
            }
            // 返回
            return [null, new \Exception($message, $response->getStatusCode())];
        }
        // 返回
        return [$bodyData, null];
    }

    /**
     * 发起异常退款
     * @access public
     * @param string $outRefundNo
     * @param string $refundId
     * @param string $type
     * @param string $bankType
     * @return array
     */
    public function applyAbnormalRefund($outRefundNo, $refundId, $type = 'MERCHANT_BANK_CARD', $options = [])
    {
        try {
            // 获取响应
            $response = $this->handler->getChainable()
            ->chain('v3/refund/domestic/refunds/' . $refundId . '/apply-abnormal-refund')
            ->post(['json' => array_merge([
                'out_refund_no' => $outRefundNo,
                'type' => $type,
            ], $options)]);
        } catch(\Exception $e){
            // 如果不是请求异常或者没有响应，则抛出异常
            if (!($e instanceof RequestException) || !$e->hasResponse()) {
                // 返回
                return [null, $e];
            }
            // 获取响应
            $response = $e->getResponse();
        }
        // 获取响应数据
        $bodyData = json_decode((string) $response->getBody(), true);
        // 解析失败
        if(!is_array($bodyData)){
            // 返回
            return [null, new \Exception('响应数据解析失败', $response->getStatusCode())];
        }
        // 如果响应状态码不是200
        if ($response->getStatusCode() != 200){
            // 错误信息
            $message = isset($bodyData['code']) ? $bodyData['code'] : '请求接口失败';
            // 如果存在错误信息
            if(isset($bodyData['message'])){
                $message = $bodyData['message'];
            }
            // 返回
            return [null, new \Exception($message, $response->getStatusCode())];
        }
        // 返回
        return [$bodyData, null];
    }
}
