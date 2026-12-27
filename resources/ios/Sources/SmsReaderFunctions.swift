import Foundation

// iOS has no way for an app to read SMS messages. These answers are empty, so that
// the same PHP code runs on both systems.
enum SmsReaderFunctions {
    class GetMessages: BridgeFunction {
        func execute(parameters: [String: Any]) throws -> [String: Any] {
            return BridgeResponse.success(data: ["messages": []])
        }
    }

    class ListSenders: BridgeFunction {
        func execute(parameters: [String: Any]) throws -> [String: Any] {
            return BridgeResponse.success(data: ["senders": []])
        }
    }

    class HasPermission: BridgeFunction {
        func execute(parameters: [String: Any]) throws -> [String: Any] {
            return BridgeResponse.success(data: ["granted": false])
        }
    }

    class RequestPermission: BridgeFunction {
        func execute(parameters: [String: Any]) throws -> [String: Any] {
            return BridgeResponse.success(data: ["requested": false])
        }
    }
}
