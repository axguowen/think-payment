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
 * 微信支付账单服务
 */
class Bill extends Base
{
    /**
     * 申请交易账单
     * @access public
     * @param string $billDate 账单日期，格式yyyy-MM-DD，仅支持三个月内的账单下载申请。
     * @param string $billType 账单类型，不填则默认是ALL
     * ALL: 返回当日所有订单信息（不含充值退款订单）
     * SUCCESS:  返回当日成功支付的订单（不含充值退款订单）
     * REFUND:  返回当日退款订单（不含充值退款订单）
     * @return array
     */
    public function tradebill($billDate, $billType = 'ALL')
    {
        try {
            // 获取响应
            $response = $this->handler->getChainable()
            ->chain('v3/refund/domestic/refunds')
            ->get(['query' => [
                'bill_date' => $billDate,
                'bill_type' => $billType,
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
     * 申请资金账单
     * @access public
     * @param string $billDate 账单日期，格式yyyy-MM-DD，仅支持三个月内的账单下载申请。
     * @param string $accountType 账单类型，不填则默认是BASIC
     * BASIC: 基本账户
     * OPERATION: 运营账户
     * FEES: 手续费账户
     * @return array
     */
    public function fundflowbill($billDate, $accountType = 'BASIC')
    {
        try {
            // 获取响应
            $response = $this->handler->getChainable()
            ->chain('v3/bill/fundflowbill')
            ->get(['query' => [
                'bill_date' => $billDate,
                'account_type' => $accountType,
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
}
